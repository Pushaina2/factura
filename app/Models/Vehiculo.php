<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Vehiculo
 * @package App\Models
 *
 * This model represents a vehicle in the application.
 * It defines the table and fillable attributes for mass assignment.
 */
class Vehiculo extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'placa', // License plate of the vehicle
        'marca', // Make/brand of the vehicle
        'modelo', // Model of the vehicle
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vehiculos'; // Assuming your table name is 'vehiculos'

    // You can define relationships here, for example:
    // public function facturas()
    // {
    //     return $this->hasMany(Factura::class);
    // }
}
