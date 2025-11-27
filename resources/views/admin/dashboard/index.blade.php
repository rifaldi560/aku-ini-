{{-- resources/views/admin/dashboard/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin E-Laundry') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h3 class="text-xl font-bold mb-6 text-gray-700">Ringkasan Operasional Hari Ini</h3>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                {{-- Card 1: Pesanan Baru --}}
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-yellow-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Pesanan Baru</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $newOrdersCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Pesanan Diproses --}}
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-blue-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.926 8.926 0 0012 21a8.972 8.972 0 005.155-1.748L19.582 17h2.64M7 4h10v3H7zM7 11h10v3H7zM7 18h10v3H7z"></path></svg>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Sedang Diproses</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $processingOrdersCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Siap Diambil/Dikirim --}}
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-green-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Siap Ambil/Kirim</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $readyOrdersCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 4: Total Pelanggan --}}
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-purple-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M7 13h10a5 5 0 010 10H7a5.002 5.002 0 010-10z"></path></svg>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Pelanggan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalUsersCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="text-xl font-bold mt-10 mb-4 text-gray-700">Menu Admin</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                {{-- Tombol Kelola Pesanan --}}
                <a href="{{ route('admin.orders.index') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">Kelola Pesanan</h4>
                            <p class="text-sm text-gray-600">Lihat dan kelola semua pesanan</p>
                        </div>
                    </div>
                </a>

                {{-- Tombol Kelola Layanan --}}
                <a href="{{ route('admin.services.index') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">Kelola Layanan</h4>
                            <p class="text-sm text-gray-600">Tambah dan edit layanan laundry</p>
                        </div>
                    </div>
                </a>

                {{-- Tombol Kelola Pesan --}}
                <a href="{{ route('admin.messages.index') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-red-500">
                    <div class="flex items-center">
                        <div class="bg-red-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">Kelola Pesan</h4>
                            <p class="text-sm text-gray-600">Balas pesan dari pelanggan</p>
                        </div>
                    </div>
                </a>

                {{-- Tombol Kelola Pelanggan --}}
                <a href="{{ route('admin.users.index') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="bg-purple-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M7 13h10a5 5 0 010 10H7a5.002 5.002 0 010-10z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">Kelola Pelanggan</h4>
                            <p class="text-sm text-gray-600">Lihat daftar semua pelanggan</p>
                        </div>
                    </div>
                </a>

                {{-- Tombol Laporan --}}
                <a href="{{ route('admin.reports.index') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-orange-500">
                    <div class="flex items-center">
                        <div class="bg-orange-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">Laporan & Statistik</h4>
                            <p class="text-sm text-gray-600">Lihat laporan penjualan</p>
                        </div>
                    </div>
                </a>

                {{-- Tombol Pengaturan --}}
                <a href="{{ route('admin.settings.index') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-gray-500">
                    <div class="flex items-center">
                        <div class="bg-gray-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">Pengaturan Sistem</h4>
                            <p class="text-sm text-gray-600">Konfigurasi aplikasi</p>
                        </div>
                    </div>
                </a>

                {{-- Tombol Profile Admin --}}
                <a href="{{ route('profile.edit') }}" class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 hover:shadow-lg transition-shadow duration-300 border-l-4 border-indigo-500">
                    <div class="flex items-center">
                        <div class="bg-indigo-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">Profile Admin</h4>
                            <p class="text-sm text-gray-600">Kelola akun admin</p>
                        </div>
                    </div>
                </a>
            </div>

            <h3 class="text-xl font-bold mt-10 mb-4 text-gray-700">Tugas Cepat</h3>

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6">
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('admin.messages.index') }}" class="text-red-600 hover:text-red-800 font-medium">
                            <i class="fas fa-envelope"></i> Cek & Balas **Pesan Pelanggan**
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.orders.index', ['status' => 'Menunggu Konfirmasi']) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-inbox"></i> Cek & Konfirmasi **Pesanan Baru** ({{ $newOrdersCount ?? 0 }})
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.services.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-list"></i> Kelola **Daftar Layanan** & Harga
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-users"></i> Lihat **Daftar Pelanggan**
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
