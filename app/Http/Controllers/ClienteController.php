<?php

namespace App\Http\Controllers;

use App\Models\Cliente; // Import the Cliente model
use Illuminate\Http\Request;

/**
 * Class ClienteController
 * @package App\Http\Controllers
 *
 * This controller handles CRUD operations for the Cliente (Client) resource.
 * It manages displaying, creating, storing, editing, updating, and deleting clients.
 */
class ClienteController extends Controller
{
    /**
     * Display a listing of the clients.
     *
     * Fetches all clients from the database and passes them to the 'clientes.index' view.
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $clientes = Cliente::all(); // Retrieve all clients from the database
        return view('clientes.index', compact('clientes')); // Pass the clients to the view
    }

    /**
     * Show the form for creating a new client.
     *
     * Returns the 'clientes.create' view, which typically contains a form
     * for inputting new client details.
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function create()
    {
        return view('clientes.create'); // Return the view for creating a new client
    }

    /**
     * Store a newly created client in storage.
     *
     * Validates the incoming request data, creates a new Cliente record,
     * and redirects to the client index page with a success message.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'nombre' => 'required|string|max:255', // 'nombre' is required, string, max 255 characters
            'nit' => 'required|string|unique:clientes|max:255', // 'nit' is required, unique in 'clientes' table, string, max 255 characters
            'telefono' => 'nullable|string|max:20', // 'telefono' is optional, string, max 20 characters
            'direccion' => 'nullable|string|max:255', // 'direccion' is optional, string, max 255 characters
        ]);

        // Create a new Cliente record using mass assignment
        Cliente::create($request->all());

        // Redirect to the clients index page with a success message
        return redirect()->route('clientes.index')->with('success', 'Cliente creado correctamente.');
    }

    /**
     * Display the specified client.
     *
     * This method is part of a resource controller, but was not provided in the
     * user's complete example. It's typically used to show details of a single client.
     * For now, it's left as a placeholder.
     *
     * @param  \App\Models\Cliente  $cliente
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function show(Cliente $cliente)
    {
        // In a typical application, you would return a view displaying the client's details:
        // return view('clientes.show', compact('cliente'));
        // For now, we'll return a simple response or redirect if not explicitly needed.
        // If this method is not used, you can remove it or exclude it from resource routes.
        return redirect()->route('clientes.index')->with('info', 'Detalles del cliente no implementados para esta ruta.');
    }

    /**
     * Show the form for editing the specified client.
     *
     * Finds the specified client and passes it to the 'clientes.edit' view,
     * which typically contains a pre-filled form for editing client details.
     *
     * @param  \App\Models\Cliente  $cliente
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente')); // Return the view for editing the client
    }

    /**
     * Update the specified client in storage.
     *
     * Validates the incoming request data, updates the specified Cliente record,
     * and redirects to the client index page with a success message.
     * The 'nit' validation includes an exception for the current client's ID.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cliente  $cliente
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Cliente $cliente)
    {
        // Validate the incoming request data for update
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nit' => 'required|string|unique:clientes,nit,' . $cliente->id . '|max:255', // 'nit' must be unique, except for the current client's ID
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ]);

        // Update the Cliente record using mass assignment
        $cliente->update($request->all());

        // Redirect to the clients index page with a success message
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado.');
    }

    /**
     * Remove the specified client from storage.
     *
     * Deletes the specified Cliente record and redirects to the client index page
     * with a success message.
     *
     * @param  \App\Models\Cliente  $cliente
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Cliente $cliente)
    {
        $cliente->delete(); // Delete the client record
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado.'); // Redirect with a success message
    }
}
