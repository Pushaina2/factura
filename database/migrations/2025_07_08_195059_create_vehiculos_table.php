<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This method is executed when the migration is run.
     * It creates the 'vehiculos' table with the specified columns.
     */
    public function up(): void
    {
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID column as primary key
            $table->string('placa')->unique(); // String column for 'placa', ensuring uniqueness
            $table->string('marca'); // String column for 'marca'
            $table->string('modelo'); // String column for 'modelo'
            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * This method is executed when the migration is rolled back.
     * It drops the 'vehiculos' table if it exists.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
