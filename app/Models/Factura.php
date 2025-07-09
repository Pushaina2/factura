<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import for BelongsTo relationship
use Illuminate\Database\Eloquent\Relations\HasMany;   // Import for HasMany relationship

/**
 * Class Factura
 * @package App\Models
 *
 * This model represents an invoice (Factura) in the application.
 * It defines the mass assignable attributes and relationships with other models.
 */
class Factura extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cliente_id',  // Foreign key for the associated client
        'fecha',       // Date of the invoice
        'subtotal',    // Subtotal amount before taxes
        'iva_total',   // Total IVA (VAT) amount
        'total',       // Grand total amount of the invoice
    ];

    /**
     * Get the client that owns the factura.
     *
     * Defines a many-to-one relationship where a Factura belongs to a Cliente.
     * This means each invoice is associated with a single client.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Get the factura items for the factura.
     *
     * Defines a one-to-many relationship where a Factura can have many FacturaItems.
     * This means each invoice can contain multiple line items.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(FacturaItem::class);
    }
}
