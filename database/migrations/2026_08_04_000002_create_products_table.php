<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 8)->unique(); // PRDCD
            $table->string('barcode', 15)->unique(); // BARCD
            $table->string('name', 100); // DESC2
            $table->decimal('hpp', 15, 2)->default(0.00); // COGS (Harga Pokok Penjualan)
            $table->decimal('price', 15, 2)->default(0.00); // Price
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null'); // SUPCO relation
            $table->integer('stock')->default(0); // Current stock
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
