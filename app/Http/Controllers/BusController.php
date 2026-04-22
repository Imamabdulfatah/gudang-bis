<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index()
    {
        $buses = Bus::orderBy('bus_number')->get();
        return view('buses.index', compact('buses'));
    }

    public function create()
    {
        return view('buses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_number' => 'required|unique:buses',
            'plate_number' => 'required',
            'type' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        Bus::create($validated);

        return redirect()->route('buses.index')->with('success', 'Armada bus berhasil ditambahkan.');
    }

    public function edit(Bus $bus)
    {
        return view('buses.edit', compact('bus'));
    }

    public function update(Request $request, Bus $bus)
    {
        $validated = $request->validate([
            'bus_number' => 'required|unique:buses,bus_number,' . $bus->id,
            'plate_number' => 'required',
            'type' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        $bus->update($validated);

        return redirect()->route('buses.index')->with('success', 'Data bus berhasil diperbarui.');
    }

    public function destroy(Bus $bus)
    {
        $bus->delete();
        return redirect()->route('buses.index')->with('success', 'Data bus berhasil dihapus.');
    }
}
