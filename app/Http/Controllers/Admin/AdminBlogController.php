<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminBlogController extends Controller
{
    public function index()
    {
        return view('admin.blog.index');
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Articolo creato con successo.');
    }

    public function edit(string $id)
    {
        return view('admin.blog.edit', compact('id'));
    }

    public function update(Request $request, string $id)
    {
        return redirect()->route('admin.blog.index')->with('success', 'Articolo aggiornato con successo.');
    }

    public function destroy(string $id)
    {
        return redirect()->route('admin.blog.index')->with('success', 'Articolo eliminato con successo.');
    }
}
