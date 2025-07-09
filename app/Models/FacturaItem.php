<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import for BelongsTo relationship

/**
 * Class FacturaItem
 * @package App\Models
 *
 * This model represents an individual item within an invoice (Factura).
 * It defines the mass assignable attributes and relationships with Factura and Producto models.
 */
class FacturaItem extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'factura_id',      // Foreign key for the associated invoice
        'producto_id',     // Foreign key for the associated product
        'cantidad',        // Quantity of the product in this item
        'precio_unitario', // Unit price of the product at the time of sale
        'iva_por_item',    // IVA (VAT) amount for this specific item
    ];

    /**
     * Get the factura that owns the factura item.
     *
     * Defines a many-to-one relationship where a FacturaItem belongs to a Factura.
     * This means each invoice item is associated with a single invoice.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class);
    }

    /**
     * Get the product associated with the factura item.
     *
     * Defines a many-to-one relationship where a FacturaItem belongs to a Producto.
     * This means each invoice item is associated with a single product.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}
