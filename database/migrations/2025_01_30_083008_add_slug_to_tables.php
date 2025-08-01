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
        Schema::table('brands', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
        });

        // Add the meta_description column to the products table
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');

        });
        // Add the meta_description column to the product_variants table
        Schema::table('product_variants', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn('slug');

        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
