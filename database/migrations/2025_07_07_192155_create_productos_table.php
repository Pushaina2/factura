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
        Schema::create('productos', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('descripcion'); // String column for product description
            $table->decimal('precio', 12, 2); // Decimal column for price, with 12 total digits and 2 decimal places
            $table->decimal('iva', 5, 2)->default(0); // Decimal column for IVA (VAT), with 5 total digits and 2 decimal places, defaults to 0
            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos'); // Drops the 'productos' table if it exists
    }
};
