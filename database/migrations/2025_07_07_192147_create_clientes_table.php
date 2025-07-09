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
     * It creates the 'clientes' table with the specified columns.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('nombre'); // String column for client name
            $table->string('nit')->unique(); // String column for NIT, must be unique
            $table->string('telefono')->nullable(); // Nullable string column for phone number
            $table->string('direccion')->nullable(); // Nullable string column for address
            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * This method is executed when the migration is rolled back.
     * It drops the 'clientes' table if it exists.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes'); // Drops the 'clientes' table if it exists
    }
};
