<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Producto;
use App\Models\Stock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\ProductoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $productos = Producto::paginate();

        return view('producto.index', compact('productos'))
            ->with('i', ($request->input('page', 1) - 1) * $productos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
//        $producto = new Producto();
        $empresas = Empresa::all();

//        return view('producto.create', compact('producto'));
        return view('producto.create', compact('empresas'));
    }

    /**
     * Store a newly created resource in storage.
     */
//    public function store(ProductoRequest $request): RedirectResponse
//    {
//        Producto::create($request->validated());
//
//        return Redirect::route('productos.index')
//            ->with('success', 'Producto created successfully.');
//    }
//    public function store(Request $request)
//    {
//        $request->validate([
//            'descripcion' => 'required|string|max:255',
//            'precio_compra' => 'required|numeric|min:0',
//            'margen' => 'required|numeric|min:0',
//            'empresa_id' => 'required|exists:empresas,id',
//            'imagen' => 'nullable|image|max:2048'
//        ]);
//
//        try {
//            Producto::create($request->all());
//            return redirect()->route('productos.index')
//                ->with('success', 'Producto creado exitosamente.');
//        } catch (\Exception $e) {
//            return redirect()->back()
//                ->with('error', 'Error al crear el producto: ' . $e->getMessage())
//                ->withInput();
//        }
//    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'precio_compra' => 'required|numeric|min:0',
            'margen' => 'required|numeric|min:0',
            'empresa_id' => 'required|exists:empresas,id',
            'cantidad_stock' => 'required|integer|min:0',
        ]);

        // Crear el producto
        $producto = Producto::create([
            'descripcion' => $request->descripcion,
            'precio_compra' => $request->precio_compra,
            'margen' => $request->margen,
            'empresa_id' => $request->empresa_id,
        ]);

        // Crear el registro de stock asociado al producto
        Stock::create([
            'producto_id' => $producto->id,
            'cantidad' => $request->cantidad_stock,
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado exitosamente con stock inicial.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $producto = Producto::find($id);

        return view('producto.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
//    public function edit($id): View
//    {
//        $producto = Producto::find($id);
//
//        return view('producto.edit', compact('producto'));
//    }
    public function edit(Producto $producto)
    {
        // Obtener todas las empresas para el dropdown
        $empresas = Empresa::all();

        return view('producto.edit', compact('producto', 'empresas'));
    }

    /**
     * Update the specified resource in storage.
     */
//    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
//    {
//        $producto->update($request->validated());
//
//        return Redirect::route('productos.index')
//            ->with('success', 'Producto updated successfully');
//    }
//    public function update(Request $request, Producto $producto)
//    {
//        $request->validate([
//            'descripcion' => 'required|string|max:255',
//            'precio_compra' => 'required|numeric|min:0',
//            'margen' => 'required|numeric|min:0',
//            'empresa_id' => 'required|exists:empresas,id',
//            'imagen' => 'nullable|image|max:2048'
//        ]);
//
//        try {
//            // Manejar la imagen si se subió una nueva
//            if ($request->hasFile('imagen')) {
//                // Eliminar imagen anterior si existe
//                if ($producto->imagen) {
//                    Storage::delete($producto->imagen);
//                }
//
//                // Guardar nueva imagen
//                $imagenPath = $request->file('imagen')->store('productos', 'public');
//                $request->merge(['imagen' => $imagenPath]);
//            }
//
//            $producto->update($request->all());
//
//            return redirect()->route('productos.index')
//                ->with('success', 'Producto actualizado exitosamente.');
//        } catch (\Exception $e) {
//            return redirect()->back()
//                ->with('error', 'Error al actualizar el producto: ' . $e->getMessage())
//                ->withInput();
//        }
//    }
    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'descripcion' => 'required',
            'precio_compra' => 'required|numeric',
            'margen' => 'required|numeric',
        ]);

        $producto->update($request->all());

        // Guardar el precio de venta calculado en la sesión
        $precioVenta = $producto->precio_compra + ($producto->precio_compra * ($producto->margen / 100));
        session()->flash('precio_venta_actualizado', [
            'producto_id' => $producto->id,
            'precio_venta' => $precioVenta
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente');
    }
    public function destroy($id): RedirectResponse
    {
        Producto::find($id)->delete();

        return Redirect::route('productos.index')
            ->with('success', 'Producto deleted successfully');
    }
//    public function getDescripcion($id)
//    {
//        $producto = Producto::find($id);
//        return response()->json([
//            'descripcion' => $producto ? $producto->descripcion : 'Producto no encontrado'
//        ]);
//    }
//
//    public function getProductosActualizados()
//    {
//        // Productos modificados en los últimos 5 minutos
//        $productos = Producto::where('updated_at', '>=', now()->subMinutes(5))->get();
//
//        return response()->json(
//            $productos->map(function($producto) {
//                return [
//                    'id' => $producto->id,
//                    'descripcion' => $producto->descripcion
//                ];
//            })
//        );
//    }
}
