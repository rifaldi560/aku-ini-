{{-- resources/views/admin/services/edit.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Layanan: ') . $service->name }}
            </h2>
            <a href="{{ route('admin.services.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.services.update', $service) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <x-input-label for="name" :value="__('Nama Layanan')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $service->name)" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="unit" :value="__('Satuan')" />
                            <select id="unit" name="unit" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="kg" {{ old('unit', $service->unit) == 'kg' ? 'selected' : '' }}>kg (Kilogram)</option>
                                <option value="pcs" {{ old('unit', $service->unit) == 'pcs' ? 'selected' : '' }}>pcs (Pieces)</option>
                            </select>
                            <x-input-error :messages="$errors->get('unit')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="price_per_unit" :value="__('Harga per Satuan (Rp)')" />
                            <x-text-input id="price_per_unit" name="price_per_unit" type="number" class="mt-1 block w-full" :value="old('price_per_unit', $service->price_per_unit)" min="100" required />
                            <x-input-error :messages="$errors->get('price_per_unit')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                {{ __('Update Layanan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
