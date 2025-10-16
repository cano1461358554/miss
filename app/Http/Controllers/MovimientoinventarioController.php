<?php

namespace App\Http\Controllers;

use App\Models\Movimientoinventario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\MovimientoinventarioRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MovimientoinventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $movimientoinventarios = Movimientoinventario::paginate();

        return view('movimientoinventario.index', compact('movimientoinventarios'))
            ->with('i', ($request->input('page', 1) - 1) * $movimientoinventarios->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $movimientoinventario = new Movimientoinventario();

        return view('movimientoinventario.create', compact('movimientoinventario'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MovimientoinventarioRequest $request): RedirectResponse
    {
        Movimientoinventario::create($request->validated());

        return Redirect::route('movimientoinventarios.index')
            ->with('success', 'Movimientoinventario created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $movimientoinventario = Movimientoinventario::find($id);

        return view('movimientoinventario.show', compact('movimientoinventario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $movimientoinventario = Movimientoinventario::find($id);

        return view('movimientoinventario.edit', compact('movimientoinventario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MovimientoinventarioRequest $request, Movimientoinventario $movimientoinventario): RedirectResponse
    {
        $movimientoinventario->update($request->validated());

        return Redirect::route('movimientoinventarios.index')
            ->with('success', 'Movimientoinventario updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Movimientoinventario::find($id)->delete();

        return Redirect::route('movimientoinventarios.index')
            ->with('success', 'Movimientoinventario deleted successfully');
    }
}
