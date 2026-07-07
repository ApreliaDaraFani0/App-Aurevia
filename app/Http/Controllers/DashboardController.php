<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Pesanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();

        $totalPesanan = Pesanan::count();

        $totalPengguna = User::count();

        $totalPendapatan = Pesanan::where('status','Completed')
                            ->sum('total');

        $produkTerbaru = Product::latest()
                            ->take(5)
                            ->get();

        $pesananTerbaru = Pesanan::with('product')
                            ->latest()
                            ->take(5)
                            ->get();

        $produkTerlaris = Product::withSum('pesanans','jumlah')
                            ->orderByDesc('pesanans_sum_jumlah')
                            ->take(5)
                            ->get();

        $pending = Pesanan::where('status','Pending')->count();

        $process = Pesanan::where('status','Process')->count();

        $completed = Pesanan::where('status','Completed')->count();

        $cancelled = Pesanan::where('status','Cancelled')->count();

        return view('dashboard', compact(
            'totalProduk',
            'totalPesanan',
            'totalPengguna',
            'totalPendapatan',
            'produkTerbaru',
            'pesananTerbaru',
            'produkTerlaris',
            'pending',
            'process',
            'completed',
            'cancelled'
        ));
    }
}