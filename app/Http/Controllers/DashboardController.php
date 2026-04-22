<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Bus;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Low Stock: Items under min_stock
        $lowStockParts = Part::whereColumn('stock', '<', 'min_stock')->get();
        
        // Stats
        $totalParts = Part::count();
        $totalBuses = Bus::count();
        $recentTransactions = StockTransaction::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact('lowStockParts', 'totalParts', 'totalBuses', 'recentTransactions'));
    }
}
