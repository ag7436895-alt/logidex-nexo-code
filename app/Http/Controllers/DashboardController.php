<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\Auth; // <-- No olvides asegurarte de que esta línea exista

class DashboardController extends Controller
{
    public function index()
    {
        // 🛡️ El Cadenero: Si NO es admin, lo mandamos a trabajar al inventario
        if (Auth::user()->role !== 'admin') {
            return redirect('/productos');
        }

        // Calculamos las estadísticas (Solo llega aquí si es admin)
        $totalProducts = Product::count();
        $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock')->count();
        $totalSales = Sale::sum('total');
        $salesCount = Sale::count();
        $totalUsers = User::count();

        return view('dashboard', compact('totalProducts', 'lowStockCount', 'totalSales', 'salesCount', 'totalUsers'));
    }
}