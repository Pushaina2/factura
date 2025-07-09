<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Import the HasFactory trait

/**
 * Class Cliente
 * @package App\Models
 *
 * This model represents a client in the application.
 * It defines the table and fillable attributes for mass assignment,
 * and includes the HasFactory trait for factory support.
 */
class Cliente extends Model
{
    use HasFactory; // Use the HasFactory trait for model factories

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'clientes'; // Specifies the table name for the model

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',    // Client's name
        'nit',       // Client's NIT (Tax Identification Number)
        'telefono',  // Client's phone number (nullable in migration)
        'direccion', // Client's address (nullable in migration)
    ];

    // You can define relationships here, for example:
    // public function facturas()
    // {
    //     return $this->hasMany(Factura::class);
    // }
}
