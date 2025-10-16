<?php

namespace App\Http\Controllers;

use App\Models\Barra;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\BarraRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class BarraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $barras = Barra::paginate();

        return view('barra.index', compact('barras'))
            ->with('i', ($request->input('page', 1) - 1) * $barras->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $barra = new Barra();

        return view('barra.create', compact('barra'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BarraRequest $request): RedirectResponse
    {
        Barra::create($request->validated());

        return Redirect::route('barras.index')
            ->with('success', 'Barra created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $barra = Barra::find($id);

        return view('barra.show', compact('barra'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $barra = Barra::find($id);

        return view('barra.edit', compact('barra'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BarraRequest $request, Barra $barra): RedirectResponse
    {
        $barra->update($request->validated());

        return Redirect::route('barras.index')
            ->with('success', 'Barra updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Barra::find($id)->delete();

        return Redirect::route('barras.index')
            ->with('success', 'Barra deleted successfully');
    }
}
