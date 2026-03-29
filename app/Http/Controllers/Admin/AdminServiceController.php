<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index()
    {
        return view('admin.services.index');
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.services.index')->with('success', 'Servizio creato con successo.');
    }

    public function edit(string $id)
    {
        return view('admin.services.edit', compact('id'));
    }

    public function update(Request $request, string $id)
    {
        return redirect()->route('admin.services.index')->with('success', 'Servizio aggiornato con successo.');
    }

    public function destroy(string $id)
    {
        return redirect()->route('admin.services.index')->with('success', 'Servizio eliminato con successo.');
    }
}
