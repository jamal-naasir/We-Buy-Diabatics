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
            Schema::create('order_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->onDelete('cascade');
                $table->string('full_name');
                $table->string('email');
                $table->string('address1');
                $table->string('address2')->nullable();
                $table->string('zip');
                $table->string('city');
                $table->string('state');
                $table->string('country');
                $table->string('paypal_email')->nullable();
                $table->boolean('shipping_label_by_mail')->default(false);
                $table->string('shipping_label')->nullable();
                $table->string('tracking_number')->nullable();
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
