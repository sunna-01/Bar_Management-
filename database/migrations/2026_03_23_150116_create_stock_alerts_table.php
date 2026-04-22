<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('current_stock');
            $table->integer('threshold');
            $table->boolean('is_read')->default(false);
            $table->timestamps(); // Cette ligne ne doit apparaître qu'UNE SEULE fois
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_alerts');
    }
};
