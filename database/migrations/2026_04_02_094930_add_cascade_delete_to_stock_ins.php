<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Supprimer l'ancienne contrainte
        Schema::table('stock_ins', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });
        
        // Recréer la contrainte avec ON DELETE CASCADE
        Schema::table('stock_ins', function (Blueprint $table) {
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
        });
        
        // Faire de même pour sale_items
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });
        
        Schema::table('sale_items', function (Blueprint $table) {
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
        });
        
        // Faire de même pour inventory_items
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });
        
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
        });
        
        // Faire de même pour stock_alerts
        Schema::table('stock_alerts', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });
        
        Schema::table('stock_alerts', function (Blueprint $table) {
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Restaurer les contraintes sans cascade
        Schema::table('stock_ins', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->foreign('product_id')->references('id')->on('products');
        });
        
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->foreign('product_id')->references('id')->on('products');
        });
        
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->foreign('product_id')->references('id')->on('products');
        });
        
        Schema::table('stock_alerts', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->foreign('product_id')->references('id')->on('products');
        });
    }
};