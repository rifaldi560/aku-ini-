{{-- resources/views/user/order/create.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🧺 Buat Pesanan Laundry Baru
            </h2>
            <a href="{{ route('dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            {{-- Progress Steps --}}
            <div class="mb-8">
                <div class="flex items-center justify-center">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center">
                            <div class="bg-blue-500 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">1</div>
                            <span class="ml-2 text-blue-600 font-medium">Pilih Layanan</span>
                        </div>
                        <div class="w-12 h-px bg-gray-300"></div>
                        <div class="flex items-center">
                            <div class="bg-gray-300 text-gray-600 w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">2</div>
                            <span class="ml-2 text-gray-500">Detail Pesanan</span>
                        </div>
                        <div class="w-12 h-px bg-gray-300"></div>
                        <div class="flex items-center">
                            <div class="bg-gray-300 text-gray-600 w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">3</div>
                            <span class="ml-2 text-gray-500">Konfirmasi</span>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('order.store') }}" class="space-y-6">
                @csrf

                {{-- Step 1: Pilih Layanan --}}
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            Langkah 1: Pilih Layanan Laundry
                        </h3>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($services as $service)
                                <div class="relative">
                                    <input type="radio" id="service_{{ $service->id }}" name="service_id" value="{{ $service->id }}"
                                           class="sr-only peer" required data-price="{{ $service->price_per_unit }}">
                                    <label for="service_{{ $service->id }}"
                                           class="block p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-300 hover:shadow-md transition-all peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:shadow-md">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="font-semibold text-gray-900">{{ $service->name }}</h4>
                                            <div class="text-right">
                                                <div class="text-lg font-bold text-blue-600">Rp{{ number_format($service->price_per_unit, 0, ',', '.') }}</div>
                                                <div class="text-xs text-gray-500">per {{ $service->unit }}</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Layanan laundry profesional
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        @error('service_id')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- Step 2: Detail Pesanan --}}
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                    <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Langkah 2: Detail Pesanan
                        </h3>
                    </div>

                    <div class="p-6 space-y-6">
                        {{-- Quantity Input --}}
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                Berapa banyak yang ingin dicuci?
                            </label>
                            <div class="flex items-center space-x-4">
                                <div class="flex-1">
                                    <input id="quantity" type="number" step="0.1" name="quantity"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg"
                                           placeholder="Contoh: 2.5" required min="0.1">
                                </div>
                                <div class="text-sm text-gray-500">
                                    <span id="unit-text">kg/pcs</span>
                                </div>
                            </div>
                            @error('quantity')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Price Calculator --}}
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Estimasi Harga:</span>
                                <span id="estimated-price" class="text-2xl font-bold text-green-600">Rp0</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">*Harga dapat berubah berdasarkan layanan yang dipilih</p>
                        </div>

                        {{-- Pickup Address --}}
                        <div>
                            <label for="pickup_address" class="block text-sm font-medium text-gray-700 mb-2">
                                Alamat Penjemputan Laundry
                            </label>
                            <div class="relative">
                                <textarea id="pickup_address" name="pickup_address" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                          placeholder="Masukkan alamat lengkap untuk penjemputan laundry..."
                                          required>{{ Auth::user()->address ?? old('pickup_address') }}</textarea>
                                <div class="absolute bottom-3 right-3 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            @error('pickup_address')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="flex justify-center">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-12 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <span class="flex items-center text-lg">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Buat Pesanan Sekarang
                        </span>
                    </button>
                </div>
            </form>

            {{-- Info Cards --}}
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-2 rounded-full mr-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-blue-900">Proses Cepat</h4>
                            <p class="text-sm text-blue-700">1-2 hari kerja</p>
                        </div>
                    </div>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-2 rounded-full mr-3">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-900">Kualitas Terjamin</h4>
                            <p class="text-sm text-green-700">Laundry profesional</p>
                        </div>
                    </div>
                </div>

                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="bg-purple-100 p-2 rounded-full mr-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-purple-900">Pickup & Delivery</h4>
                            <p class="text-sm text-purple-700">Jemput & antar</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dynamic price calculation
        document.addEventListener('DOMContentLoaded', function() {
            const serviceRadios = document.querySelectorAll('input[name="service_id"]');
            const quantityInput = document.getElementById('quantity');
            const estimatedPrice = document.getElementById('estimated-price');
            const unitText = document.getElementById('unit-text');

            function updatePrice() {
                const selectedService = document.querySelector('input[name="service_id"]:checked');
                const quantity = parseFloat(quantityInput.value) || 0;

                if (selectedService && quantity > 0) {
                    const price = parseFloat(selectedService.dataset.price);
                    const total = price * quantity;
                    estimatedPrice.textContent = 'Rp' + total.toLocaleString('id-ID');
                } else {
                    estimatedPrice.textContent = 'Rp0';
                }
            }

            serviceRadios.forEach(radio => {
                radio.addEventListener('change', updatePrice);
            });

            quantityInput.addEventListener('input', updatePrice);
        });
    </script>
</x-app-layout>
