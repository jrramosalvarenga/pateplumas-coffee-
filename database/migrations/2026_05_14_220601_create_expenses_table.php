<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_number', 20)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('category', [
                'supermercado',
                'recibo_luz',
                'recibo_agua',
                'recibo_internet',
                'recibo_telefono',
                'alquiler',
                'nomina',
                'mantenimiento',
                'otros',
            ]);
            $table->string('description', 255);
            $table->string('supplier', 100)->nullable();
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['efectivo', 'tarjeta', 'transferencia'])->default('efectivo');
            $table->date('expense_date');
            $table->string('receipt_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
