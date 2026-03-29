<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminPricingController extends Controller
{
    public function index()
    {
        return view('admin.pricing.index');
    }

    public function create()
    {
        return view('admin.pricing.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
        ]);

        return redirect()->route('admin.pricing.index')->with('success', 'Prezzo aggiunto con successo.');
    }

    public function edit(string $id)
    {
        return view('admin.pricing.edit', compact('id'));
    }

    public function update(Request $request, string $id)
    {
        return redirect()->route('admin.pricing.index')->with('success', 'Prezzo aggiornato con successo.');
    }

    public function destroy(string $id)
    {
        return redirect()->route('admin.pricing.index')->with('success', 'Prezzo eliminato con successo.');
    }
}
