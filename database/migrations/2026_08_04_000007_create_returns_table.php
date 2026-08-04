<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number')->unique();
            $table->string('type'); // 'to_supplier' or 'from_customer'
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers');
            $table->foreignId('sale_id')->nullable()->constrained('sales');
            $table->decimal('total_price', 15, 2);
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
