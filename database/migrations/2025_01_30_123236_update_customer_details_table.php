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
        Schema::table('customer_details', function (Blueprint $table) {
            // used id foriegn key to link to user table
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('whatsapp')->nullable();
            $table->string('image')->nullable();
            $table->string('preferred_contact_method')->nullable();
            $table->string('payment_details')->nullable();
            $table->string('current_address')->nullable();
            $table->string('delivery_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_details', function (Blueprint $table) {
            $table->dropColumn(['whatsapp', 'image','preferred_contact_method', 'payment_details', 'current_address', 'delivery_address','user_id']);
        });
    }
};
