<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Sends the order notification emails (customer bank-transfer instructions + admin alert)
 * synchronously, and records on the order whether each one was sent or failed.
 *
 * A mail failure never throws: checkout and the admin resend action always continue.
 * Mail transport settings come from Admin → Settings (applied in AppServiceProvider).
 */
class OrderMailer
{
    const BANK_NAME = 'Paul Stromberg';
    const BANK_SORT_CODE = '30-96-91';
    const BANK_ACCOUNT = '13746563';

    public const TYPES = ['admin', 'customer'];

    /**
     * Send both emails.
     *
     * @param  array|null  $discounts  [['name' => ..., 'amount' => pence], ...] as submitted at checkout.
     *                                 When null (e.g. resend), one combined discount line is derived from the order.
     */
    public function sendAll(Order $order, ?array $discounts = null): void
    {
        $vars = $this->buildVars($order, $discounts);
        $this->sendCustomer($order, $vars);
        $this->sendAdmin($order, $vars);
    }

    /** Send (or resend) one email: 'admin' or 'customer'. Returns the resulting status. */
    public function send(Order $order, string $type): string
    {
        $vars = $this->buildVars($order, null);

        return $type === 'customer'
            ? $this->sendCustomer($order, $vars)
            : $this->sendAdmin($order, $vars);
    }

    private function sendCustomer(Order $order, array $vars): string
    {
        if (blank($vars['customerEmail'])) {
            return $this->record($order, 'customer', 'skipped', 'Order has no customer email address.');
        }

        $text = "Order Received - {$vars['ref']}\n\n"
            . "Thank you, {$vars['customerName']}.\n\n"
            . "Please transfer {$vars['total']} to:\n"
            . "Account Name: {$vars['bank']['name']}\n"
            . "Sort Code: {$vars['bank']['sortCode']}\n"
            . "Account Number: {$vars['bank']['account']}\n"
            . "Reference: {$vars['ref']}\n\n"
            . "Your order:\n{$vars['summaryText']}{$vars['commentsText']}\n\n"
            . "Delivery address:\n{$vars['address']}\n\n"
            . "Your order will be shipped next working day after payment is received.\n\n"
            . "Research-Chem UK\n"
            . "Laboratory Research Reagents";

        try {
            Mail::send(['html' => 'emails.order-customer', 'raw' => $text], $vars, function ($m) use ($vars) {
                $m->to($vars['customerEmail'], $vars['customerName'])
                    ->subject("Order Received - {$vars['ref']} | Research-Chem");
                if ($vars['adminEmail']) {
                    $m->replyTo($vars['adminEmail']);
                }
            });
        } catch (\Throwable $e) {
            Log::error("[order {$vars['ref']}] customer email failed: " . $e->getMessage());

            return $this->record($order, 'customer', 'failed', $e->getMessage());
        }

        return $this->record($order, 'customer', 'sent');
    }

    private function sendAdmin(Order $order, array $vars): string
    {
        $adminEmail = $vars['adminEmail'];
        if (blank($adminEmail)) {
            return $this->record($order, 'admin', 'skipped', 'No admin notification email is configured (Admin → Settings → Email).');
        }

        $phoneLine = $vars['customerPhone'] ? "Phone: {$vars['customerPhone']}\n" : '';
        $text = "New bank-transfer order received.\n\n"
            . "Ref: {$vars['ref']}\n"
            . "Customer: {$vars['customerName']} <{$vars['customerEmail']}>\n"
            . $phoneLine
            . "Address:\n{$vars['address']}\n"
            . "Total: {$vars['total']}\n\n"
            . "{$vars['summaryText']}{$vars['commentsText']}\n\n"
            . "View in admin: {$vars['adminUrl']}\n";

        try {
            Mail::send(['html' => 'emails.order-admin', 'raw' => $text], $vars, function ($m) use ($vars, $adminEmail) {
                $m->to($adminEmail)
                    ->replyTo($vars['customerEmail'], $vars['customerName'])
                    ->subject("New Order {$vars['ref']} - {$vars['customerName']} - {$vars['total']}");
            });
        } catch (\Throwable $e) {
            Log::error("[order {$vars['ref']}] admin email failed: " . $e->getMessage());

            return $this->record($order, 'admin', 'failed', $e->getMessage());
        }

        return $this->record($order, 'admin', 'sent');
    }

    /** Persist the result on the order. Never throws (e.g. if the migration has not run yet). */
    private function record(Order $order, string $type, string $status, ?string $error = null): string
    {
        if (! $order->exists) {
            return $status;
        }

        try {
            $order->forceFill([
                "{$type}_mail_status" => $status,
                "{$type}_mail_sent_at" => now(),
                "{$type}_mail_error" => $error ? mb_substr($error, 0, 2000) : null,
            ]);
            $order->timestamps = false; // don't bump updated_at for a mail attempt
            $order->save();
        } catch (\Throwable $e) {
            Log::error("[order {$order->ref}] could not save {$type} mail status: " . $e->getMessage());
        } finally {
            $order->timestamps = true;
        }

        return $status;
    }

    private function buildVars(Order $order, ?array $discounts): array
    {
        $gbp = fn ($pence) => '£' . number_format(((int) $pence) / 100, 2);

        $rows = [];
        $itemsTotal = 0;
        foreach ($order->items ?? [] as $item) {
            $qty = (int) ($item['quantity'] ?? 1);
            $line = ((int) ($item['price'] ?? 0)) * $qty;
            $itemsTotal += $line;
            $rows[] = ['name' => $item['name'] ?? 'Item', 'qty' => $qty, 'total' => $gbp($line)];
        }

        if ($discounts === null) {
            // Individual discount lines are not stored. Orders priced server-side (OrderPricing) keep the
            // list-price subtotal plus discount_pence, and each item's per-unit sale_price, so the
            // site-wide sale can be split out again; older orders stored the subtotal after discounts.
            $discounts = [];
            $totalDiscount = (int) $order->discount_pence > 0
                ? (int) $order->discount_pence
                : max(0, $itemsTotal - (int) $order->subtotal_pence);
            $sale = 0;
            foreach ($order->items ?? [] as $item) {
                if (isset($item['sale_price'])) {
                    $sale += max(0, (int) $item['price'] - (int) $item['sale_price']) * (int) ($item['quantity'] ?? 1);
                }
            }
            $sale = min($sale, $totalDiscount);
            if ($sale > 0) {
                $discounts[] = ['name' => 'Sale discount', 'amount' => $sale];
            }
            if ($totalDiscount - $sale > 0) {
                $discounts[] = ['name' => $sale > 0 ? 'Multi-buy discount' : 'Discounts', 'amount' => $totalDiscount - $sale];
            }
        }
        $discounts = array_map(fn ($d) => [
            'name' => $d['name'] ?? 'Discount',
            'amount' => $gbp($d['amount'] ?? 0),
        ], $discounts);

        $address = implode("\n", array_filter([
            $order->address_line1,
            $order->address_line2,
            $order->city,
            $order->postcode,
            $order->country ?: 'United Kingdom',
        ]));

        $shipping = (int) $order->shipping_pence === 0 ? 'Free' : $gbp($order->shipping_pence);
        $total = $gbp($order->total_pence);
        $comments = (string) ($order->customer_notes ?? '');

        $summaryText = implode("\n", array_merge(
            array_map(fn ($r) => "- {$r['name']} x {$r['qty']} = {$r['total']}", $rows),
            array_map(fn ($d) => "- {$d['name']} -{$d['amount']}", $discounts),
            ["Delivery: {$shipping}", "Total: {$total}"]
        ));

        return [
            'ref' => $order->ref,
            'placedAt' => ($order->placed_at ?? now())->format('d M Y, H:i'),
            'customerName' => $order->customer_name,
            'customerEmail' => $order->customer_email,
            'customerPhone' => $order->customer_phone,
            'address' => $address,
            'comments' => $comments,
            'rows' => $rows,
            'discounts' => $discounts,
            'shipping' => $shipping,
            'total' => $total,
            'bank' => [
                'name' => self::BANK_NAME,
                'sortCode' => self::BANK_SORT_CODE,
                'account' => self::BANK_ACCOUNT,
            ],
            'adminEmail' => config('mail.admin_address'),
            'adminUrl' => $order->exists ? route('admin.orders.show', $order->id) : route('admin.orders.index'),
            'summaryText' => $summaryText,
            'commentsText' => $comments !== '' ? "\n\nComments:\n{$comments}" : '',
        ];
    }
}
