<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Service;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;

class OrderController extends Controller
{
    // Rute: GET /laundry/order/create
    public function create()
    {
        $services = Service::all();
        return view('user.order.create', compact('services'));
    }

    // Rute: POST /laundry/order
    public function store(Request $request)
    {
        // 1. Validasi Input (minimal)
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'quantity' => 'required|numeric|min:0.1',
            'pickup_address' => 'required|string|max:255',
        ]);

        // 2. Hitung Total Harga
        $service = Service::find($request->service_id);
        $totalPrice = $service->price_per_unit * $request->quantity;

        // 3. Buat Order Baru
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $totalPrice,
            'pickup_address' => $request->pickup_address,
            'status' => 'Menunggu Konfirmasi',
        ]);

        // 4. Tambahkan Detail Order
        OrderDetail::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'quantity' => $request->quantity,
            'subtotal' => $totalPrice,
            // 'notes' => $request->notes, // Tambahkan ini jika ada input notes di form
        ]);

        return redirect()->route('order.history')->with('success', 'Pesanan berhasil dibuat! Menunggu konfirmasi Admin.');
    }

    // Rute: GET /laundry/history
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->with('details.service')->orderBy('created_at', 'desc')->paginate(10);
        return view('user.order.history', compact('orders'));
    }

    // Rute: GET /laundry/history/{order}
    public function show(Order $order)
    {
        // Pastikan User hanya melihat pesanannya sendiri (Authorization)
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $order->load('details.service');
        return view('user.order.show', compact('order'));
    }

    // Rute: GET /laundry/invoice/{order}
    public function printInvoice(Order $order)
    {
        // Pastikan User hanya mencetak pesanannya sendiri (Authorization)
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $order->load('details.service');
        // View ini harus dioptimalkan untuk cetak (CSS minimal/print-friendly)
        return view('user.order.invoice_print', compact('order'));
    }
}
