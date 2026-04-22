<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\StockTransaction;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransactionController extends Controller
{
    public function create()
    {
        $parts = \App\Models\Part::all();
        $buses = \App\Models\Bus::all();
        return view('stock_transactions.create', compact('parts', 'buses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'part_id' => 'required|exists:parts,id',
            'bus_id' => 'nullable|exists:buses,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'mechanic_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Ambil data part dengan lockForUpdate untuk mencegah race condition
                $part = Part::lockForUpdate()->findOrFail($validated['part_id']);

                // Buat record transaksi stok
                StockTransaction::create($validated);

                // Update stok di master part
                if ($validated['type'] === 'in') {
                    $part->stock += $validated['quantity'];
                } elseif ($validated['type'] === 'out') {
                    if ($part->stock < $validated['quantity']) {
                        throw new \Exception('Stok part tidak mencukupi untuk transaksi keluar.');
                    }
                    $part->stock -= $validated['quantity'];
                }
                
                $part->save();

                // Kirim notifikasi WhatsApp jika transaksi keluar dan stok mencapai min_stock
                if ($validated['type'] === 'out' && $part->stock <= $part->min_stock) {
                    WhatsappService::sendAlert($part);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi stok berhasil disimpan.',
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal: ' . $e->getMessage()
            ], 400);
        }
    }
}
