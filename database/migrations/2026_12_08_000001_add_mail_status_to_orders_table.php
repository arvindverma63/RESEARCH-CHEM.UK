<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Track delivery of the order notification emails (admin + customer).
     * Status is one of: sent, failed, skipped. NULL = unknown (orders placed before tracking).
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('admin_mail_status', 16)->nullable()->after('admin_notes');
            $table->timestamp('admin_mail_sent_at')->nullable()->after('admin_mail_status');
            $table->text('admin_mail_error')->nullable()->after('admin_mail_sent_at');
            $table->string('customer_mail_status', 16)->nullable()->after('admin_mail_error');
            $table->timestamp('customer_mail_sent_at')->nullable()->after('customer_mail_status');
            $table->text('customer_mail_error')->nullable()->after('customer_mail_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'admin_mail_status', 'admin_mail_sent_at', 'admin_mail_error',
                'customer_mail_status', 'customer_mail_sent_at', 'customer_mail_error',
            ]);
        });
    }
};
