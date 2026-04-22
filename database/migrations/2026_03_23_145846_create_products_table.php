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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();// sucrerie, Boisson gazeuse, Eau, etc.
            $table->foreignId('packaging_id')->constrained()->onDelete('restrict');
            $table->decimal('volume', 8, 2)->nullable(); // Contenance (33cl, 50cl, etc.)
            $table->string('volume_unit')->default('cl'); // cl, ml, l
            $table->decimal('purchase_price', 10, 2);// Prix d'achat
            $table->decimal('selling_price', 10, 2); // Prix de vente
            $table->foreignId('supplier_id')->constrained()->onDelete('restrict');
            $table->integer('stock_quantity')->default(0); // Stock en bouteilles unitaires
            $table->integer('alert_threshold')->default(48); // Seuil d'alerte (ex: 2 casiers = 48 bouteilles)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
