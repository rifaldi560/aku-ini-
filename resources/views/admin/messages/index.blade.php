{{-- resources/views/admin/messages/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center">
            📬 Inbox Pesan Pelanggan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Pesan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $messages->total() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <div class="bg-yellow-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Pesan Belum Dibaca</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $messages->where('read_at', null)->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-lg rounded-xl p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Sudah Dibalas</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $messages->where('read_at', '!=', null)->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Messages List --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Inbox Pesan - Balas Langsung
                    </h3>
                </div>

                <div class="divide-y divide-gray-200">
                    @forelse ($messages as $message)
                        <div class="p-6 {{ $message->read_at ? 'bg-gray-50' : 'bg-blue-50 border-l-4 border-blue-400' }}">
                            {{-- Message Header --}}
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-start space-x-4 flex-1">
                                    {{-- User Avatar --}}
                                    <div class="bg-green-100 p-3 rounded-full flex-shrink-0">
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>

                                    {{-- Message Info --}}
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-2">
                                            <h4 class="text-lg font-semibold text-gray-900">{{ $message->conversation->user->name }}</h4>
                                            <span class="text-sm text-gray-500">({{ $message->conversation->user->email }})</span>
                                            @if(!$message->read_at)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    Baru
                                                </span>
                                            @endif
                                        </div>
                                        <h5 class="font-medium text-gray-800 mb-2">{{ $message->conversation->subject }}</h5>
                                        <p class="text-xs text-gray-500 mb-3">{{ $message->created_at->format('l, d F Y \p\u\k\u\l H:i') }}</p>
                                    </div>
                                </div>

                                {{-- Quick Actions --}}
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.messages.show', $message->conversation) }}"
                                       class="inline-flex items-center px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                        Lihat Chat
                                    </a>
                                </div>
                            </div>

                            {{-- Message Content --}}
                            <div class="bg-gray-50 rounded-lg p-4 mb-4 border-l-4 border-green-400">
                                <p class="text-gray-800 whitespace-pre-line">{{ $message->message }}</p>
                            </div>

                            {{-- Reply Form --}}
                            <div class="border-t border-gray-200 pt-4">
                                <form method="POST" action="{{ route('admin.messages.replyToMessage', $message) }}" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label for="reply-{{ $message->id }}" class="block text-sm font-medium text-gray-700 mb-2">
                                            Balas Pesan Ini
                                        </label>
                                        <textarea id="reply-{{ $message->id }}" name="reply" rows="3"
                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                                  placeholder="Ketik balasan Anda..."
                                                  required maxlength="2000"></textarea>
                                        <div class="flex justify-between items-center mt-1">
                                            <p class="text-xs text-gray-500">Maksimal 2000 karakter</p>
                                            <span id="reply-char-count-{{ $message->id }}" class="text-xs text-gray-500">0/2000</span>
                                        </div>
                                        @error('reply')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="flex justify-end space-x-3">
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                            </svg>
                                            Kirim Balasan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        {{-- Empty State --}}
                        <div class="p-12 text-center">
                            <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Inbox Kosong</h3>
                            <p class="text-gray-500">Belum ada pesan dari pelanggan yang perlu dibalas.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($messages->hasPages())
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                        {{ $messages->links() }}
                    </div>
                @endif
            </div>

            {{-- Help Section --}}
            <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6">
                <div class="flex items-start space-x-4">
                    <div class="bg-blue-500 p-2 rounded-lg flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-blue-900 mb-2">Panduan Inbox</h4>
                        <ul class="text-sm text-blue-800 space-y-1">
                            <li>• <strong>Pesan baru</strong> ditandai dengan background biru</li>
                            <li>• Balas langsung dari form di bawah setiap pesan</li>
                            <li>• Klik "Lihat Chat" untuk melihat percakapan lengkap</li>
                            <li>• Pesan yang sudah dibaca akan berwarna abu-abu</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Character counter for all reply textareas
        document.addEventListener('DOMContentLoaded', function() {
            @foreach($messages as $message)
                const textarea{{ $message->id }} = document.getElementById('reply-{{ $message->id }}');
                const charCount{{ $message->id }} = document.getElementById('reply-char-count-{{ $message->id }}');

                if (textarea{{ $message->id }}) {
                    textarea{{ $message->id }}.addEventListener('input', function() {
                        const count = this.value.length;
                        charCount{{ $message->id }}.textContent = count + '/2000';

                        if (count > 1800) {
                            charCount{{ $message->id }}.className = 'text-xs text-red-500';
                        } else if (count > 1600) {
                            charCount{{ $message->id }}.className = 'text-xs text-yellow-500';
                        } else {
                            charCount{{ $message->id }}.className = 'text-xs text-gray-500';
                        }
                    });
                }
            @endforeach
        });
    </script>
</x-app-layout>
