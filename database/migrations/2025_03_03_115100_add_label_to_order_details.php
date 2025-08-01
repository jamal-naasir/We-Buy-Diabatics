<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->string('usps_label_option')->nullable()->after('shipping_label_by_mail');
            $table->string('fedex_label_option')->nullable()->after('usps_label_option');
            $table->string('payment_status')->nullable()->default('Unpaid')->after('shipping_method');
            $table->timestamp('paid_at')->nullable()->after('payment_status');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn(['usps_label_option', 'fedex_label_option','payment_status', 'paid_at']);
        });
    }
};
