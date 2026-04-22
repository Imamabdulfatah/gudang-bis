<?php

namespace App\Http\Controllers;

use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index()
    {
        $parts = Part::orderBy('name')->get();
        return view('parts.index', compact('parts'));
    }

    public function create()
    {
        return view('parts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|unique:parts',
            'name' => 'required',
            'category' => 'required',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'required',
        ]);

        Part::create($validated);

        return redirect()->route('parts.index')->with('success', 'Suku cadang berhasil ditambahkan.');
    }

    public function edit(Part $part)
    {
        return view('parts.edit', compact('part'));
    }

    public function update(Request $request, Part $part)
    {
        $validated = $request->validate([
            'sku' => 'required|unique:parts,sku,' . $part->id,
            'name' => 'required',
            'category' => 'required',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'required',
        ]);

        $part->update($validated);

        return redirect()->route('parts.index')->with('success', 'Suku cadang berhasil diperbarui.');
    }

    public function destroy(Part $part)
    {
        $part->delete();
        return redirect()->route('parts.index')->with('success', 'Suku cadang berhasil dihapus.');
    }
}
