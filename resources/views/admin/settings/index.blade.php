{{-- resources/views/admin/settings/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Sistem') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf

                {{-- Informasi Aplikasi --}}
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Aplikasi</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="app_name" :value="__('Nama Aplikasi')" />
                                <x-text-input id="app_name" name="app_name" type="text" class="mt-1 block w-full" :value="old('app_name', $settings['app_name'])" required />
                                <x-input-error :messages="$errors->get('app_name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="contact_email" :value="__('Email Kontak')" />
                                <x-text-input id="contact_email" name="contact_email" type="email" class="mt-1 block w-full" :value="old('contact_email', $settings['contact_email'])" required />
                                <x-input-error :messages="$errors->get('contact_email')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-input-label for="app_description" :value="__('Deskripsi Aplikasi')" />
                            <textarea id="app_description" name="app_description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('app_description', $settings['app_description']) }}</textarea>
                            <x-input-error :messages="$errors->get('app_description')" class="mt-2" />
                        </div>
                    </div>
                </div>

                {{-- Informasi Kontak & Bisnis --}}
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Kontak & Bisnis</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="contact_phone" :value="__('Nomor Telepon')" />
                                <x-text-input id="contact_phone" name="contact_phone" type="text" class="mt-1 block w-full" :value="old('contact_phone', $settings['contact_phone'])" required />
                                <x-input-error :messages="$errors->get('contact_phone')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="max_orders_per_day" :value="__('Maksimal Pesanan per Hari')" />
                                <x-text-input id="max_orders_per_day" name="max_orders_per_day" type="number" class="mt-1 block w-full" :value="old('max_orders_per_day', $settings['max_orders_per_day'])" min="1" max="1000" required />
                                <x-input-error :messages="$errors->get('max_orders_per_day')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-input-label for="business_address" :value="__('Alamat Bisnis')" />
                            <textarea id="business_address" name="business_address" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('business_address', $settings['business_address']) }}</textarea>
                            <x-input-error :messages="$errors->get('business_address')" class="mt-2" />
                        </div>

                        <div class="mt-6">
                            <x-input-label for="business_hours" :value="__('Jam Operasional')" />
                            <x-text-input id="business_hours" name="business_hours" type="text" class="mt-1 block w-full" :value="old('business_hours', $settings['business_hours'])" required />
                            <x-input-error :messages="$errors->get('business_hours')" class="mt-2" />
                        </div>
                    </div>
                </div>

                {{-- Pengaturan Fitur --}}
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Pengaturan Fitur</h3>

                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input id="allow_online_payment" name="allow_online_payment" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" value="1" {{ old('allow_online_payment', $settings['allow_online_payment']) ? 'checked' : '' }}>
                                <label for="allow_online_payment" class="ml-2 block text-sm text-gray-900">
                                    Izinkan Pembayaran Online
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input id="maintenance_mode" name="maintenance_mode" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" value="1" {{ old('maintenance_mode', $settings['maintenance_mode']) ? 'checked' : '' }}>
                                <label for="maintenance_mode" class="ml-2 block text-sm text-gray-900">
                                    Mode Maintenance (Sistem dalam perbaikan)
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input id="notification_email_enabled" name="notification_email_enabled" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" value="1" {{ old('notification_email_enabled', $settings['notification_email_enabled']) ? 'checked' : '' }}>
                                <label for="notification_email_enabled" class="ml-2 block text-sm text-gray-900">
                                    Aktifkan Notifikasi Email
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <div class="flex items-center justify-end">
                    <x-primary-button>
                        {{ __('Simpan Pengaturan') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
