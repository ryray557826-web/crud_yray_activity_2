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
            Schema::create('salon_orders', function (Blueprint $table) {
                $table->id();
                $table->string('customer_name');
                
                // Links to your other tables
                $table->foreignId('service_id')->nullable()->constrained('salon_service')->onDelete('set null');
                $table->foreignId('employee_id')->nullable()->constrained('salon_employee')->onDelete('set null');
                
                // Snapshots (Crucial for logging!)
                $table->string('service_name');  // Store the name as text here
                $table->decimal('price', 8, 2);  // Store the price paid here
                $table->string('duration');      // Store the duration here
                
                $table->date('order_date');
                $table->string('status');        // e.g., 'Completed', 'Cancelled'
                $table->timestamps();
            });    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salon_orders');
    }
};
