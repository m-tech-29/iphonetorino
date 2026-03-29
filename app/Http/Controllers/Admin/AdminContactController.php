<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminContactController extends Controller
{
    public function index()
    {
        return view('admin.contacts.index');
    }

    public function show(string $id)
    {
        return view('admin.contacts.show', compact('id'));
    }

    public function destroy(string $id)
    {
        return redirect()->route('admin.contacts.index')->with('success', 'Contatto eliminato con successo.');
    }
}
