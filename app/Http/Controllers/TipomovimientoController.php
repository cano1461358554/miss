<?php

namespace App\Http\Controllers;

use App\Models\Tipomovimiento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\TipomovimientoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class TipomovimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $tipomovimientos = Tipomovimiento::paginate();

        return view('tipomovimiento.index', compact('tipomovimientos'))
            ->with('i', ($request->input('page', 1) - 1) * $tipomovimientos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $tipomovimiento = new Tipomovimiento();

        return view('tipomovimiento.create', compact('tipomovimiento'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TipomovimientoRequest $request): RedirectResponse
    {
        Tipomovimiento::create($request->validated());

        return Redirect::route('tipomovimientos.index')
            ->with('success', 'Tipomovimiento created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $tipomovimiento = Tipomovimiento::find($id);

        return view('tipomovimiento.show', compact('tipomovimiento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $tipomovimiento = Tipomovimiento::find($id);

        return view('tipomovimiento.edit', compact('tipomovimiento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TipomovimientoRequest $request, Tipomovimiento $tipomovimiento): RedirectResponse
    {
        $tipomovimiento->update($request->validated());

        return Redirect::route('tipomovimientos.index')
            ->with('success', 'Tipomovimiento updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Tipomovimiento::find($id)->delete();

        return Redirect::route('tipomovimientos.index')
            ->with('success', 'Tipomovimiento deleted successfully');
    }
}
