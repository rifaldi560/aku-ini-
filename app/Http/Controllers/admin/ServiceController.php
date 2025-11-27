<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    // Rute: GET /admin/services
    public function index()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    // Rute: GET /admin/services/create
    public function create()
    {
        return view('admin.services.create');
    }

    // Rute: POST /admin/services
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|in:kg,pcs',
            'price_per_unit' => 'required|numeric|min:100',
        ]);

        Service::create($request->all());

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Rute: GET /admin/services/{service}/edit
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    // Rute: PUT/PATCH /admin/services/{service}
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|in:kg,pcs',
            'price_per_unit' => 'required|numeric|min:100',
        ]);

        $service->update($request->all());

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    // Rute: DELETE /admin/services/{service}
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
