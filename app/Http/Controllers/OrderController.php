<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderMailer;
use App\Services\OrderPricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    const BANK_NAME = 'Paul Stromberg';
    const BANK_SORT_CODE = '30-96-91';
    const BANK_ACCOUNT = '13746563';

    public function placeBankTransferOrder(Request $request)
    {
        $validated = $request->validate([
            'customerName' => 'required|string|max:150',
            'customerEmail' => 'required|email|max:150',
            'customerPhone' => 'nullable|string|max:40',
            'customerAddress' => 'required|array',
            'customerAddress.line1' => 'required|string|max:200',
            'customerAddress.city' => 'required|string|max:100',
            'customerAddress.postcode' => 'required|string|max:20',
            'customerComments' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1|max:100',
            'items.*.id' => 'required|string|max:200',
            'items.*.quantity' => 'nullable|integer|min:1|max:999',
            // Prices, discounts and totals sent by the browser are ignored: the order is priced
            // server-side from the catalogue, including the site-wide sale (OrderPricing).
            'shippingFee' => 'nullable|integer',
            'discounts' => 'nullable|array',
            'finalTotal' => 'nullable|integer',
        ]);

        $quote = OrderPricing::quote($validated['items']);
        if ($quote['unresolved'] || ! $quote['items']) {
            return response()->json([
                'success' => false,
                'error' => 'Some items in your cart are no longer available ('
                    . implode(', ', array_slice($quote['unresolved'], 0, 5))
                    . '). Please remove them and add them again from the product page.',
            ], 422);
        }
        if (isset($validated['finalTotal']) && (int) $validated['finalTotal'] !== $quote['total']) {
            Log::info('[order] client total ' . $validated['finalTotal'] . ' differs from server total ' . $quote['total']);
        }

        // Stored items keep the list price as 'price' plus the per-unit 'sale_price';
        // the sale and multi-buy reductions are the order's discount lines.
        $validated['items'] = $quote['items'];
        $validated['discounts'] = $quote['discounts'];

        $date = now()->format('Ymd');
        $rand = strtoupper(Str::random(4));
        $ref = "RC-{$date}-{$rand}";

        $shippingFee = $quote['shipping'];
        $finalTotal = $quote['total'];
        $subtotal = $quote['subtotal']; // list-price items total; discount_pence holds the reductions

        // Save order to Database
        $order = null;
        try {
            $order = Order::create([
                'ref' => $ref,
                'customer_name' => $validated['customerName'],
                'customer_email' => $validated['customerEmail'],
                'customer_phone' => $validated['customerPhone'] ?? null,
                'address_line1' => $validated['customerAddress']['line1'] ?? '',
                'address_line2' => $validated['customerAddress']['line2'] ?? null,
                'city' => $validated['customerAddress']['city'] ?? '',
                'postcode' => $validated['customerAddress']['postcode'] ?? '',
                'country' => $validated['customerAddress']['country'] ?? 'United Kingdom',
                'items' => $validated['items'],
                'subtotal_pence' => $subtotal,
                'discount_pence' => $quote['discount_total'],
                'shipping_pence' => $shippingFee,
                'total_pence' => $finalTotal,
                'payment_method' => 'bank_transfer',
                'status' => 'pending',
                'customer_notes' => $validated['customerComments'] ?? null,
                'placed_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Keep resilient
        }

        $orderData = [
            'ref' => $ref,
            'placedAt' => now()->toIso8601String(),
            'customerName' => $validated['customerName'],
            'customerEmail' => $validated['customerEmail'],
            'customerPhone' => $validated['customerPhone'] ?? null,
            'customerAddress' => $validated['customerAddress'],
            'customerComments' => $validated['customerComments'] ?? '',
            'items' => $validated['items'],
            'shippingFee' => $shippingFee,
            'discounts' => $validated['discounts'] ?? [],
            'finalTotal' => $finalTotal,
            'bankDetails' => [
                'name' => self::BANK_NAME,
                'sortCode' => self::BANK_SORT_CODE,
                'account' => self::BANK_ACCOUNT,
            ]
        ];

        // Store to orders log file
        $ordersDir = storage_path('app/orders');
        if (!is_dir($ordersDir)) {
            mkdir($ordersDir, 0755, true);
        }
        file_put_contents($ordersDir . '/orders.jsonl', json_encode($orderData) . PHP_EOL, FILE_APPEND);

        // Send synchronously and record sent/failed per email on the order. Never throws.
        // If the DB insert failed, still email from an unsaved copy (status can't be recorded).
        try {
            $mailOrder = $order ?? new Order([
                'ref' => $ref,
                'customer_name' => $validated['customerName'],
                'customer_email' => $validated['customerEmail'],
                'customer_phone' => $validated['customerPhone'] ?? null,
                'address_line1' => $validated['customerAddress']['line1'] ?? '',
                'address_line2' => $validated['customerAddress']['line2'] ?? null,
                'city' => $validated['customerAddress']['city'] ?? '',
                'postcode' => $validated['customerAddress']['postcode'] ?? '',
                'country' => $validated['customerAddress']['country'] ?? 'United Kingdom',
                'items' => $validated['items'],
                'subtotal_pence' => $subtotal,
                'discount_pence' => $quote['discount_total'],
                'shipping_pence' => $shippingFee,
                'total_pence' => $finalTotal,
                'customer_notes' => $validated['customerComments'] ?? null,
                'placed_at' => now(),
            ]);
            app(OrderMailer::class)->sendAll($mailOrder, $validated['discounts'] ?? []);
        } catch (\Throwable $e) {
            Log::error('[order] notification emails failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'ref' => $ref,
            'total' => $finalTotal,
            'discounts' => $quote['discounts'],
            'shippingFee' => $shippingFee,
            'bank' => [
                'name' => self::BANK_NAME,
                'sortCode' => self::BANK_SORT_CODE,
                'account' => self::BANK_ACCOUNT,
            ]
        ]);
    }
}
