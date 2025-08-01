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
            $table->text('meta_description')->nullable()->after('name');
            // add meta_tags and meta_title as well
            $table->text('meta_title')->nullable()->after('meta_description');
            $table->text('meta_tags')->nullable()->after('meta_title');
        });

        // Add the meta_description column to the products table
        Schema::table('products', function (Blueprint $table) {
            $table->text('meta_description')->nullable()->after('name');
            $table->text('meta_title')->nullable()->after('meta_description');
            $table->text('meta_tags')->nullable()->after('meta_title');

        });
        // Add the meta_description column to the product_variants table
        Schema::table('product_variants', function (Blueprint $table) {
            $table->text('meta_description')->nullable()->after('type');
            $table->text('meta_title')->nullable()->after('meta_description');
            $table->text('meta_tags')->nullable()->after('meta_title');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn('meta_description');
            $table->dropColumn('meta_title');
            $table->dropColumn('meta_tags');

        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('meta_description');
            $table->dropColumn('meta_title');
            $table->dropColumn('meta_tags');
        });
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn('meta_description');
            $table->dropColumn('meta_title');
            $table->dropColumn('meta_tags');
        });

    }
};
