<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman laporan dan statistik.
     * Rute: GET /admin/reports
     */
    public function index(Request $request)
    {
        // Periode laporan (default: bulan ini)
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Statistik Utama
        $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate])->count();
        $totalRevenue = Order::whereBetween('created_at', [$startDate, $endDate])->sum('total_price');
        $completedOrders = Order::whereBetween('created_at', [$startDate, $endDate])
                               ->where('status', 'Selesai')->count();
        $cancelledOrders = Order::whereBetween('created_at', [$startDate, $endDate])
                               ->where('status', 'Dibatalkan')->count();

        // Pesanan per Status
        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
                              ->whereBetween('created_at', [$startDate, $endDate])
                              ->groupBy('status')
                              ->get();

        // Pendapatan per Layanan
        $revenueByService = Order::join('order_details', 'orders.id', '=', 'order_details.order_id')
                                ->join('services', 'order_details.service_id', '=', 'services.id')
                                ->selectRaw('services.name, SUM(order_details.subtotal) as total_revenue, SUM(order_details.quantity) as total_quantity')
                                ->whereBetween('orders.created_at', [$startDate, $endDate])
                                ->groupBy('services.id', 'services.name')
                                ->orderBy('total_revenue', 'desc')
                                ->get();

        // Trend Pesanan Harian (7 hari terakhir)
        $dailyOrders = Order::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                           ->whereBetween('created_at', [Carbon::now()->subDays(7), Carbon::now()])
                           ->groupBy('date')
                           ->orderBy('date')
                           ->get();

        // Layanan Terpopuler
        $popularServices = Service::withCount(['orderDetails' => function ($query) use ($startDate, $endDate) {
            $query->join('orders', 'order_details.order_id', '=', 'orders.id')
                  ->whereBetween('orders.created_at', [$startDate, $endDate]);
        }])
        ->orderBy('order_details_count', 'desc')
        ->take(5)
        ->get();

        return view('admin.reports.index', compact(
            'totalOrders',
            'totalRevenue',
            'completedOrders',
            'cancelledOrders',
            'ordersByStatus',
            'revenueByService',
            'dailyOrders',
            'popularServices',
            'startDate',
            'endDate'
        ));
    }
}
