<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan.
     * Rute: GET /admin/orders
     */
    public function index()
    {
        $orders = Order::with('user')
                      ->orderBy('created_at', 'desc')
                      ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan tertentu.
     * Rute: GET /admin/orders/{order}
     */
    public function show(Order $order)
    {
        // Muat user dan rincian layanan
        $order->load('user', 'details.service');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan.
     * Rute: PUT /admin/orders/{order}/status
     */
    public function updateStatus(Request $request, Order $order)
    {
        // Definisikan status yang valid
        $validStatuses = ['Menunggu Konfirmasi', 'Diproses', 'Siap Diambil/Dikirim', 'Selesai', 'Dibatalkan'];

        // Validasi Status
        $request->validate([
            'status' => ['required', Rule::in($validStatuses)],
        ]);

        $order->status = $request->input('status');
        $order->save();

        // Di sini Anda bisa menambahkan logika Notifikasi (Email/Webhook)

        return redirect()->route('admin.orders.show', $order)->with('success', "Status pesanan #{$order->id} berhasil diubah menjadi {$order->status}.");
    }

    /**
     * Mencetak Invoice Admin.
     * Rute: GET /admin/orders/{order}/print
     */
    public function printInvoice(Order $order)
    {
        $order->load('user', 'details.service');
        // Menggunakan view yang sama atau serupa dengan user, tetapi mungkin dengan logo internal
        return view('admin.orders.invoice_print', compact('order'));
    }
}
