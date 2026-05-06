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
        Schema::table('products', function (Blueprint $table) {
            $table->string('unit')->nullable()->after('stock');
            $table->renameColumn('price', 'selling_price');
            $table->decimal('purchase_price', 15, 2)->nullable()->after('stock');
            $table->string('weight_size')->nullable()->after('selling_price');
            $table->string('storage_location')->nullable()->after('weight_size');
            $table->integer('minimum_stock')->default(0)->after('storage_location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['unit', 'purchase_price', 'weight_size', 'storage_location', 'minimum_stock']);
            $table->renameColumn('selling_price', 'price');
        });
    }
};
