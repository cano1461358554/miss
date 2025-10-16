<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Stock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\StockRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
//    public function index(Request $request): View
//    {
//        $stocks = Stock::paginate();
//
//        return view('stock.index', compact('stocks'))
//            ->with('i', ($request->input('page', 1) - 1) * $stocks->perPage());
//    }
    public function index()
    {
        // CARGAR STOCKS CON LA RELACIÓN DE PRODUCTOS - ESTA ES LA LÍNEA CLAVE
        $stocks = Stock::with('producto')->paginate(10);

        return view('stock.index', compact('stocks'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }
    /**
     * Show the form for creating a new resource.
     */
//    public function create(): View
//    {
//        $stock = new Stock();
//
//        return view('stock.create', compact('stock'));
//    }
    public function create()
    {
        // OBTENER PRODUCTOS EXISTENTES PARA EL SELECT
        $productos = Producto::all();

        return view('stock.create', compact('productos'));
    }

    /**
     * Store a newly created resource in storage.
     */
//    public function store(StockRequest $request): RedirectResponse
//    {
//        Stock::create($request->validated());
//
//        return Redirect::route('stocks.index')
//            ->with('success', 'Stock created successfully.');
//    }
    public function store(Request $request)
    {
        // Validar que el producto exista
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:0'
        ]);

        // Verificar que el producto realmente existe
        $producto = Producto::find($request->producto_id);
        if (!$producto) {
            return redirect()->back()
                ->withErrors(['producto_id' => 'El producto seleccionado no existe'])
                ->withInput();
        }

        // Crear el stock
        Stock::create($request->all());

        return redirect()->route('stocks.index')
            ->with('success', 'Stock creado correctamente');
    }
    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $stock = Stock::find($id);

        return view('stock.show', compact('stock'));
    }

    /**
     * Show the form for editing the specified resource.
     */
//    public function edit($id): View
//    {
//        $stock = Stock::find($id);
//
//        return view('stock.edit', compact('stock'));
//    }
    public function edit(Stock $stock)
    {
        // Cargar la relación con producto
        $stock->load('producto');

        return view('stock.edit', compact('stock'));
    }
    /**
     * Update the specified resource in storage.
     */
//    public function update(StockRequest $request, Stock $stock): RedirectResponse
//    {
//        $stock->update($request->validated());
//
//        return Redirect::route('stocks.index')
//            ->with('success', 'Stock updated successfully');
//    }
    public function update(Request $request, Stock $stock)
    {
        // Validar los datos
        $request->validate([
            'cantidad' => 'required|integer|min:0'
        ]);

        // Actualizar el stock
        $stock->update($request->all());

        return redirect()->route('stocks.index')
            ->with('success', 'Stock actualizado correctamente');
    }
    public function destroy($id): RedirectResponse
    {
        Stock::find($id)->delete();

        return Redirect::route('stocks.index')
            ->with('success', 'Stock deleted successfully');
    }
}
