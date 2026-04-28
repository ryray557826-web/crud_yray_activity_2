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
            Schema::create('salon_service', function (Blueprint $table) {
                $table->id();
                $table->string('service_name');
                $table->decimal('price', 8, 2);
                // CHANGE THIS LINE:
                $table->integer('duration'); // Stores duration in minutes (e.g., 30, 60)
                $table->timestamps();
            });
        }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salon_service');
    }
};
