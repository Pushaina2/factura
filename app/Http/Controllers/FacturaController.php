<?php

namespace App\Http\Controllers;

use App\Models\Factura;   // Import the Factura model
use App\Models\Cliente;   // Import the Cliente model
use App\Models\FacturaItem; // Import the FacturaItem model
use App\Models\Producto;  // Import the Producto model
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Import the DomPDF Facade

/**
 * Class FacturaController
 * @package App\Http\Controllers
 *
 * This controller handles operations related to invoices (Facturas).
 * It provides methods for displaying invoice listings, creating new invoices,
 * storing invoice data, showing individual invoices, generating PDF invoices,
 * and generating a ticket view for an invoice.
 */
class FacturaController extends Controller
{
    /**
     * Display a listing of the invoices.
     *
     * Fetches the latest invoices with pagination and passes them to the 'facturas.index' view.
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $facturas = Factura::latest()->paginate(10); // Get latest invoices with pagination
        return view('facturas.index', compact('facturas')); // Pass invoices to the view
    }

    /**
     * Show the form for creating a new invoice.
     *
     * Fetches all clients to populate a dropdown or selection in the invoice creation form,
     * then returns the 'facturas.create' view.
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function create()
    {
        $clientes = Cliente::all(); // Get all clients to select from
        // You might also need to pass products here if the form allows selecting them
        // $productos = Producto::all();
        return view('facturas.create', compact('clientes')); // Pass clients to the view
    }

    /**
     * Store a newly created invoice in storage.
     *
     * Validates the incoming request data, creates a new Factura record,
     * and handles the storage of associated invoice items (services/products).
     * Redirects to the invoice index page with a success message.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate the incoming request data for storing a new invoice
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id', // 'cliente_id' is required and must exist in the 'clientes' table
            'servicios' => 'required|array', // 'servicios' should be an array (for invoice items)
            'cantidades' => 'required|array', // 'cantidades' should be an array (for invoice items)
            'servicios.*' => 'exists:productos,id', // Each service ID must exist in the 'productos' table
            'cantidades.*' => 'integer|min:1', // Each quantity must be an integer and at least 1
        ]);

        // Initialize invoice totals
        $subtotal = 0;
        $ivaTotal = 0;

        // Create a new Factura instance
        $factura = new Factura();
        $factura->cliente_id = $request->cliente_id;
        $factura->fecha = now(); // Set the current date for the invoice

        // Temporarily save to get an ID for FacturaItem creation
        $factura->subtotal = 0; // Will be updated later
        $factura->iva_total = 0; // Will be updated later
        $factura->total = 0; // Will be updated later
        $factura->save();

        // Iterate through services/items and save them as FacturaItem records
        foreach ($request->servicios as $index => $productoId) {
            $producto = Producto::find($productoId);
            if ($producto) {
                $cantidad = $request->cantidades[$index] ?? 1;
                $precio = $producto->precio; // Assuming 'precio' attribute on Product model
                // Calculate IVA for the item (example 19% IVA)
                $iva = $precio * $cantidad * 0.19;

                FacturaItem::create([
                    'factura_id' => $factura->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'iva_por_item' => $iva,
                ]);

                $subtotal += $precio * $cantidad;
                $ivaTotal += $iva;
            }
        }

        // Update the invoice with calculated totals
        $factura->subtotal = $subtotal;
        $factura->iva_total = $ivaTotal;
        $factura->total = $subtotal + $ivaTotal;
        $factura->save(); // Save the updated totals to the invoice

        return redirect()->route('facturas.index')->with('success', 'Factura registrada correctamente.');
    }

    /**
     * Display the specified invoice.
     *
     * Finds the specified invoice and passes it to the 'facturas.show' view.
     *
     * @param  \App\Models\Factura  $factura
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function show(Factura $factura)
    {
        // Eager load client and items with their products for display
        $factura->load('cliente', 'items.producto');
        return view('facturas.show', compact('factura')); // Pass the invoice to the view
    }

    /**
     * Generate a PDF for the specified invoice.
     *
     * Loads the necessary relationships (client, items with products),
     * generates a PDF from the 'facturas.pdf' view using DomPDF,
     * and returns it as a download.
     *
     * @param  \App\Models\Factura  $factura
     * @return \Illuminate\Http\Response
     */
    public function generarPDF(Factura $factura)
    {
        // Load necessary relationships to ensure all data is available in the PDF view
        $factura->load('cliente', 'items.producto');

        // These variables are already accessible via $factura->cliente and $factura->items,
        // but explicitly passing them can sometimes make the view cleaner or
        // is necessary if the view expects them as separate variables.
        $cliente = $factura->cliente;
        $items = $factura->items;

        // Generate the PDF using the 'facturas.pdf' view
        // Ensure 'facturas.pdf' view exists and is correctly structured for PDF generation
        $pdf = Pdf::loadView('facturas.pdf', compact('factura', 'cliente', 'items'));

        // Download the generated PDF file
        return $pdf->download('factura-' . $factura->id . '.pdf');
    }

    /**
     * Generate a ticket view for the specified invoice.
     *
     * Loads the associated client and invoice items with their products,
     * then returns the 'facturas.ticket' view. This view is typically
     * formatted for a small receipt or ticket printout.
     *
     * @param  \App\Models\Factura  $factura
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function generarTicket(Factura $factura)
    {
        // Eager load the 'cliente' and 'items.producto' relationships
        $factura->load('cliente', 'items.producto');
        return view('facturas.ticket', compact('factura')); // Pass the invoice to the view
    }
}