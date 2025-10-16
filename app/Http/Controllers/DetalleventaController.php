<?php

namespace App\Http\Controllers;

use App\Models\Detalleventa;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\DetalleventaRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class DetalleventaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $detalleventas = Detalleventa::paginate();

        return view('detalleventa.index', compact('detalleventas'))
            ->with('i', ($request->input('page', 1) - 1) * $detalleventas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
//    public function create(): View
//    {
//        $detalleventa = new Detalleventa();
//
//        return view('detalleventa.create', compact('detalleventa'));
//    }
//
//    /**
//     * Store a newly created resource in storage.
//     */
//    public function store(DetalleventaRequest $request): RedirectResponse
//    {
//        Detalleventa::create($request->validated());
//
//        return Redirect::route('detalleventas.index')
//            ->with('success', 'Detalleventa created successfully.');
//    }
    public function create()
    {
        // Obtener todas las ventas y productos para los dropdowns
        $ventas = Venta::latest()->get();
        $productos = Producto::with('empresa')->get();

        return view('detalleventa.create', compact('ventas', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venta_id' => 'required|exists:ventas,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0'
        ]);

        try {
            DetalleVenta::create($request->all());

            return redirect()->route('detalleventa.index')
                ->with('success', 'Detalle de venta creado exitosamente.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear el detalle de venta: ' . $e->getMessage())
                ->withInput();
        }
    }
    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $detalleventa = Detalleventa::find($id);

        return view('detalleventa.show', compact('detalleventa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $detalleventa = Detalleventa::find($id);

        return view('detalleventa.edit', compact('detalleventa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DetalleventaRequest $request, Detalleventa $detalleventa): RedirectResponse
    {
        $detalleventa->update($request->validated());

        return Redirect::route('detalleventas.index')
            ->with('success', 'Detalleventa updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Detalleventa::find($id)->delete();

        return Redirect::route('detalleventas.index')
            ->with('success', 'Detalleventa deleted successfully');
    }
}
