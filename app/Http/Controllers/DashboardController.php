<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Factura;
use App\Models\User;
use App\Models\Cliente;

class DashboardController extends Controller
{
    public function index()
    {
        $vehiculosCount = Vehiculo::count();
        $totalRecaudado = Factura::sum('total');
        $personalCount = User::where('rol', '!=', 'admin')->count(); // Puedes ajustar esto si no usas roles
        $clientesCount = Cliente::count();
        $ultimasFacturas = Factura::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'vehiculosCount',
            'totalRecaudado',
            'personalCount',
            'clientesCount',
            'ultimasFacturas'
        ));
    }
}
