<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('salon_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('salon_orders')->onDelete('cascade');
            $table->decimal('amount', 8, 2);
            $table->string('payment_method'); // e.g., 'Cash', 'Credit Card', 'G-Cash'
            $table->string('transaction_id')->nullable(); // For external reference numbers
            $table->timestamp('paid_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salon_payments');
    }
};