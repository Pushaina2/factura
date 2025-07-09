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
        Schema::create('factura_items', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key

            // Foreign key to the 'facturas' table
            // If a factura is deleted, its items will also be deleted
            $table->foreignId('factura_id')->constrained('facturas')->onDelete('cascade');

            // Foreign key to the 'productos' table
            // If a producto is deleted, its associated items in invoices will also be deleted
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');

            $table->integer('cantidad'); // Integer column for quantity
            $table->decimal('precio_unitario', 12, 2); // Decimal column for unit price, 12 total digits, 2 decimal places
            $table->decimal('iva_por_item', 12, 2); // Decimal column for IVA per item, 12 total digits, 2 decimal places

            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factura_items'); // Drops the 'factura_items' table if it exists
    }
};
