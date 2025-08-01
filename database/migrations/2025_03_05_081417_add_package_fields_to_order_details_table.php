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
            $table->string('package_dimensions')->nullable();
            $table->integer('package_weight')->nullable();
            $table->integer('label_count')->nullable();
            $table->boolean('manual_package')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn(['package_dimensions', 'package_weight', 'label_count', 'manual_package']);
        });
    }
};
