<?php

namespace App\Http\Controllers;

use App\Models\Boleto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class BoletoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('boletos/Index', [
            'boletos' => Boleto::query()
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('boletos/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codigo' => ['required', 'string', 'max:255', 'unique:boletos,codigo'],
            'pasajero' => ['required', 'string', 'max:255'],
            'origen' => ['required', 'string', 'max:255'],
            'destino' => ['required', 'string', 'max:255'],
            'fecha_viaje' => ['required', 'date'],
            'precio' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', Rule::in(['emitido', 'usado', 'cancelado'])],
        ]);

        Boleto::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Boleto creado correctamente.',
        ]);

        return to_route('boletos.index');
    }

    public function show(Boleto $boleto): Response
    {
        return Inertia::render('boletos/Show', [
            'boleto' => $boleto,
        ]);
    }

    public function edit(Boleto $boleto): Response
    {
        return Inertia::render('boletos/Edit', [
            'boleto' => $boleto,
        ]);
    }

    public function update(Request $request, Boleto $boleto): RedirectResponse
    {
        $validated = $request->validate([
            'codigo' => ['required', 'string', 'max:255', Rule::unique('boletos', 'codigo')->ignore($boleto)],
            'pasajero' => ['required', 'string', 'max:255'],
            'origen' => ['required', 'string', 'max:255'],
            'destino' => ['required', 'string', 'max:255'],
            'fecha_viaje' => ['required', 'date'],
            'precio' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', Rule::in(['emitido', 'usado', 'cancelado'])],
        ]);

        $boleto->update($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Boleto actualizado correctamente.',
        ]);

        return to_route('boletos.index');
    }

    public function destroy(Boleto $boleto): RedirectResponse
    {
        $boleto->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Boleto eliminado correctamente.',
        ]);

        return to_route('boletos.index');
    }
}
