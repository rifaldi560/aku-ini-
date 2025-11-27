<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; // Model untuk data pesanan
use App\Models\User;  // Model untuk data pengguna

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama untuk Admin dengan ringkasan statistik.
     * Rute: GET /admin/dashboard
     */
    public function index()
    {
        // 1. Ambil data statistik berdasarkan status pesanan

        // Pesanan yang baru masuk dan menunggu konfirmasi
        $newOrdersCount = Order::where('status', 'Menunggu Konfirmasi')->count();

        // Pesanan yang sedang dalam proses pencucian
        $processingOrdersCount = Order::where('status', 'Diproses')->count();

        // Pesanan yang sudah selesai dicuci dan siap diambil/dikirim
        $readyOrdersCount = Order::where('status', 'Siap Diambil/Dikirim')->count();

        // 2. Ambil total jumlah pelanggan (user dengan role = 0)
        // Asumsi: Admin memiliki role = 1, User (Pelanggan) memiliki role = 0
        $totalUsersCount = User::where('role', 0)->count();

        // 3. Kirim data ke view
        return view('admin.dashboard.index', compact(
            'newOrdersCount',
            'processingOrdersCount',
            'readyOrdersCount',
            'totalUsersCount'
        ));
    }
}
