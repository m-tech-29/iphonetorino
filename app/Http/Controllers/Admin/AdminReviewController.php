<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index()
    {
        return view('admin.reviews.index');
    }

    public function create()
    {
        return view('admin.reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:1000',
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Recensione aggiunta con successo.');
    }

    public function edit(string $id)
    {
        return view('admin.reviews.edit', compact('id'));
    }

    public function update(Request $request, string $id)
    {
        return redirect()->route('admin.reviews.index')->with('success', 'Recensione aggiornata con successo.');
    }

    public function destroy(string $id)
    {
        return redirect()->route('admin.reviews.index')->with('success', 'Recensione eliminata con successo.');
    }
}
