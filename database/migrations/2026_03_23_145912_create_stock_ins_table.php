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
        Schema::create('stock_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('restrict');
            $table->foreignId('supplier_id')->constrained()->onDelete('restrict');
            $table->integer('quantity'); // Nombre de bouteilles reçues
            $table->integer('pack_quantity')->nullable(); // Nombre de casiers/cartons reçus
            $table->decimal('unit_price', 10, 2); // Prix d'achat unitaire
            $table->decimal('total_price', 12, 2); // Prix total
            $table->date('entry_date');
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->constrained(); // Qui a enregistré l'entrée
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_ins');
    }
};
