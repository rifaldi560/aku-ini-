<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pelanggan - E-Laundry') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Welcome Message --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-2">Selamat datang, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-gray-600">Kelola pesanan laundry Anda dengan mudah melalui dashboard ini.</p>
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-blue-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Pesanan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->orders()->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-green-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Pesanan Selesai</p>
                            <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->orders()->where('status', 'Selesai')->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-yellow-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Menunggu Konfirmasi</p>
                            <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->orders()->where('status', 'Menunggu Konfirmasi')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main Actions --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                {{-- Buat Pesanan Baru --}}
                <a href="{{ route('order.create') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-4 rounded-full mr-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-semibold text-gray-900">Buat Pesanan Baru</h4>
                            <p class="text-gray-600 mt-1">Pesan layanan laundry sekarang</p>
                            <div class="mt-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    Cepat & Mudah
                                </span>
                            </div>
                        </div>
                    </div>
                </a>

                {{-- Lihat Riwayat Pesanan --}}
                <a href="{{ route('order.history') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-4 rounded-full mr-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-semibold text-gray-900">Riwayat Pesanan</h4>
                            <p class="text-gray-600 mt-1">Lihat semua pesanan Anda</p>
                            <div class="mt-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    {{ Auth::user()->orders()->count() }} Pesanan
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Recent Orders --}}
            @if(Auth::user()->orders()->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Pesanan Terbaru</h3>
                        <a href="{{ route('order.history') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat Semua →</a>
                    </div>

                    <div class="space-y-3">
                        @foreach(Auth::user()->orders()->with('details.service')->latest()->take(3) as $order)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex items-center space-x-4">
                                <div class="bg-gray-100 p-2 rounded-full">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">#{{ $order->id }}</p>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y') }}</p>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $order->status == 'Selesai' ? 'bg-green-100 text-green-800' :
                                       ($order->status == 'Dibatalkan' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ $order->status }}
                                </span>
                            </div>

                            <div>
                                <a href="{{ route('order.show', $order) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Detail</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Info Section --}}
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Informasi Layanan</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <p>Pesanan Anda akan diproses dalam 1-2 hari kerja. Anda akan menerima notifikasi ketika status pesanan berubah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
