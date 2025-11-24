<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Laptop;
use App\Models\Transaction;

class LandingController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalLaptops = Laptop::count();
        $activeRentals = Transaction::where('status', 'proses_sewa')->count();

        // Ambil semua laptop
        $laptops = Laptop::latest()->get();

        // 🔹 Ambil komentar & rating dari transaksi yang sudah ada rating + komentar
        $reviews = Transaction::with('user')
            ->whereNotNull('rating')
            ->whereNotNull('komentar')
            ->where('status', 'selesai') // hanya yang sudah selesai
            ->latest()
            ->take(10) // ambil 10 review terbaru
            ->get();

        return view('landing', compact('totalUsers', 'totalLaptops', 'activeRentals', 'laptops', 'reviews'));
    }
}
