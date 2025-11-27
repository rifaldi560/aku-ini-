<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class SettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan sistem.
     * Rute: GET /admin/settings
     */
    public function index()
    {
        // Ambil pengaturan dari cache atau default
        $settings = [
            'app_name' => config('app.name', 'E-Laundry'),
            'app_description' => Cache::get('app_description', 'Sistem Laundry Online'),
            'contact_email' => Cache::get('contact_email', 'admin@elaundry.com'),
            'contact_phone' => Cache::get('contact_phone', '0812-xxxx-xxxx'),
            'business_address' => Cache::get('business_address', 'Jl. Contoh No. 123, Kota'),
            'business_hours' => Cache::get('business_hours', 'Senin - Sabtu: 08:00 - 17:00'),
            'max_orders_per_day' => Cache::get('max_orders_per_day', 50),
            'allow_online_payment' => Cache::get('allow_online_payment', false),
            'maintenance_mode' => Cache::get('maintenance_mode', false),
            'notification_email_enabled' => Cache::get('notification_email_enabled', true),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Menyimpan pengaturan sistem.
     * Rute: POST /admin/settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'required|string|max:500',
            'contact_email' => 'required|email',
            'contact_phone' => 'required|string|max:20',
            'business_address' => 'required|string|max:500',
            'business_hours' => 'required|string|max:255',
            'max_orders_per_day' => 'required|integer|min:1|max:1000',
            'allow_online_payment' => 'boolean',
            'maintenance_mode' => 'boolean',
            'notification_email_enabled' => 'boolean',
        ]);

        // Simpan pengaturan ke cache
        Cache::forever('app_description', $request->app_description);
        Cache::forever('contact_email', $request->contact_email);
        Cache::forever('contact_phone', $request->contact_phone);
        Cache::forever('business_address', $request->business_address);
        Cache::forever('business_hours', $request->business_hours);
        Cache::forever('max_orders_per_day', $request->max_orders_per_day);
        Cache::forever('allow_online_payment', $request->boolean('allow_online_payment'));
        Cache::forever('maintenance_mode', $request->boolean('maintenance_mode'));
        Cache::forever('notification_email_enabled', $request->boolean('notification_email_enabled'));

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
