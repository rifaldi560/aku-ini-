{{-- resources/views/admin/messages/show.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between bg-blue-600 text-white px-4 py-3 shadow-lg">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.messages.index') }}" class="text-white hover:text-blue-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white">{{ $conversation->user->name }}</h3>
                        <p class="text-xs text-blue-100">{{ $conversation->user->email }}</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <div class="text-xs text-blue-100">
                    {{ $conversation->subject }}
                </div>
                <form method="POST" action="{{ route('admin.messages.close', $conversation) }}" class="inline">
                    @csrf
                    @method('POST')
                    <button type="submit" class="text-blue-200 hover:text-white transition-colors" title="Tutup Conversation">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="flex flex-col h-screen bg-gray-100">
        {{-- Chat Messages Area --}}
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4" style="max-height: calc(100vh - 200px);">
            @forelse($messages as $message)
                @if($message->isFromAdmin())
                    {{-- Admin Message (Right Side) --}}
                    <div class="flex justify-end">
                        <div class="bg-blue-500 text-white rounded-l-lg rounded-tr-lg px-4 py-2 max-w-xs lg:max-w-md shadow-md">
                            <p class="text-sm">{{ $message->message }}</p>
                            <p class="text-xs text-blue-100 mt-1 flex justify-end">
                                {{ $message->created_at->format('H:i') }}
                                @if($message->isRead())
                                    <svg class="w-3 h-3 ml-1 text-blue-200" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                @else
                                    <svg class="w-3 h-3 ml-1 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                @endif
                            </p>
                        </div>
                    </div>
                @else
                    {{-- User Message (Left Side) --}}
                    <div class="flex">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="bg-white rounded-r-lg rounded-tl-lg px-4 py-2 max-w-xs lg:max-w-md shadow-md">
                                <p class="text-sm text-gray-800">{{ $message->message }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $message->created_at->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                {{-- Welcome Message --}}
                <div class="flex justify-center">
                    <div class="text-center bg-white rounded-lg p-6 shadow-md max-w-md">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Mulai Chat dengan {{ $conversation->user->name }}</h3>
                        <p class="text-gray-600 text-sm">Kirim pesan pertama untuk merespons pertanyaan pelanggan.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Message Input Area --}}
        <div class="bg-white border-t border-gray-200 p-4">
            <form method="POST" action="{{ route('admin.messages.reply', $conversation) }}" class="flex items-end space-x-3">
                @csrf
                <div class="flex-1">
                    <textarea id="message-input" name="message" rows="1"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                              placeholder="Ketik balasan Anda..."
                              required
                              onkeydown="if(event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); this.form.submit(); }"
                              style="min-height: 48px; max-height: 120px;"></textarea>
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white p-3 rounded-lg transition-colors flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <script>
        // Auto scroll to bottom when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const chatMessages = document.getElementById('chat-messages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        });

        // Auto resize textarea
        document.getElementById('message-input').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
    </script>
</x-app-layout>

            {{-- Message Status --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Status Pesan
                    </h3>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-center">
                        <span class="inline-flex items-center px-6 py-3 rounded-full text-lg font-medium
                            {{ $message->status === 'replied' ? 'bg-green-100 text-green-800' :
                               ($message->status === 'read' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                            @if($message->status === 'unread')
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Belum Dibaca
                            @elseif($message->status === 'read')
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                Sudah Dibaca
                            @else
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Sudah Dibalas
                            @endif
                            {{ $message->status === 'replied' ? 'Sudah Dibalas' : ($message->status === 'read' ? 'Sedang Diproses' : 'Pesan Baru') }}
                        </span>
                    </div>

                    <div class="mt-4 text-center text-sm text-gray-600">
                        <p>Dari: <strong>{{ $message->user->name }}</strong> ({{ $message->user->email }})</p>
                        <p>Dikirim pada: {{ $message->created_at->format('l, d F Y \p\u\k\u\l H:i') }}</p>
                        @if($message->isReplied())
                            <p>Dibalas pada: {{ $message->updated_at->format('l, d F Y \p\u\k\u\l H:i') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Customer Message --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Pesan dari {{ $message->user->name }}
                    </h3>
                </div>

                <div class="p-6">
                    <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-6">
                        <div class="flex items-start space-x-4">
                            <div class="bg-indigo-500 p-2 rounded-full flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-semibold text-indigo-900">{{ $message->user->name }}</h4>
                                    <span class="text-sm text-indigo-600">{{ $message->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="bg-white rounded-lg p-4 border border-indigo-200">
                                    <h5 class="font-medium text-gray-900 mb-2">{{ $message->subject }}</h5>
                                    <p class="text-gray-700 whitespace-pre-line">{{ $message->message }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Admin Reply --}}
            @if($message->isReplied())
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                    <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Balasan Admin
                        </h3>
                    </div>

                    <div class="p-6">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                            <div class="flex items-start space-x-4">
                                <div class="bg-green-500 p-2 rounded-full flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-semibold text-green-900">Admin E-Laundry</h4>
                                        <span class="text-sm text-green-600">{{ $message->updated_at->format('d M Y, H:i') }}</span>
                                    </div>
                                    <div class="bg-white rounded-lg p-4 border border-green-200">
                                        <p class="text-gray-700 whitespace-pre-line">{{ $message->reply }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- Reply Form --}}
                <div id="reply-form" class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                    <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                            </svg>
                            Balas Pesan
                        </h3>
                    </div>

                    <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="p-6">
                        @csrf

                        <div class="mb-6">
                            <label for="reply" class="block text-sm font-medium text-gray-700 mb-2">
                                Balasan Anda
                            </label>
                            <textarea id="reply" name="reply" rows="8"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"
                                      placeholder="Tuliskan balasan yang jelas dan membantu untuk pelanggan..."
                                      required maxlength="2000"></textarea>
                            <div class="flex justify-between items-center mt-1">
                                <p class="text-xs text-gray-500">Maksimal 2000 karakter</p>
                                <span id="reply-char-count" class="text-xs text-gray-500">0/2000</span>
                            </div>
                            @error('reply')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Preview Section --}}
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-medium text-gray-900">Pratinjau Balasan</h4>
                                <button type="button" onclick="togglePreview()"
                                        class="text-sm text-blue-600 hover:text-blue-800">
                                    <span id="preview-toggle">Tampilkan Pratinjau</span>
                                </button>
                            </div>
                            <div id="preview-content" class="hidden bg-white rounded border p-3 text-sm text-gray-700">
                                <!-- Preview will be populated by JavaScript -->
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.messages.index') }}"
                               class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors">
                                Batal
                            </a>
                            <button type="submit" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-6 py-3 rounded-lg font-medium transition-all transform hover:scale-105 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                Kirim Balasan
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Customer Info --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Informasi Pelanggan
                    </h3>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <p class="text-gray-900 font-medium">{{ $message->user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <p class="text-gray-900">{{ $message->user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                            <p class="text-gray-900">{{ $message->user->phone ?? 'Tidak tersedia' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Total Pesanan</label>
                            <p class="text-gray-900 font-medium">{{ $message->user->orders()->count() }} pesanan</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6">
                <div class="flex items-start space-x-4">
                    <div class="bg-blue-500 p-2 rounded-lg flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-blue-900 mb-2">Aksi Cepat</h4>
                        <div class="flex flex-wrap gap-2">
                            <a href="mailto:{{ $message->user->email }}?subject=Re: {{ $message->subject }}"
                               class="inline-flex items-center px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Email Langsung
                            </a>
                            <a href="{{ route('admin.orders.index', ['search' => $message->user->email]) }}"
                               class="inline-flex items-center px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Lihat Pesanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Character counter for reply textarea
        document.addEventListener('DOMContentLoaded', function() {
            const replyTextarea = document.getElementById('reply');
            const charCount = document.getElementById('reply-char-count');
            const previewContent = document.getElementById('preview-content');
            const previewToggle = document.getElementById('preview-toggle');

            function updateCharCount() {
                if (replyTextarea) {
                    const count = replyTextarea.value.length;
                    charCount.textContent = count + '/2000';

                    if (count > 1800) {
                        charCount.className = 'text-xs text-red-500';
                    } else if (count > 1600) {
                        charCount.className = 'text-xs text-yellow-500';
                    } else {
                        charCount.className = 'text-xs text-gray-500';
                    }
                }
            }

            function updatePreview() {
                if (replyTextarea && previewContent) {
                    const text = replyTextarea.value;
                    previewContent.textContent = text || 'Balasan Anda akan muncul di sini...';
                }
            }

            if (replyTextarea) {
                replyTextarea.addEventListener('input', function() {
                    updateCharCount();
                    if (previewContent && !previewContent.classList.contains('hidden')) {
                        updatePreview();
                    }
                });
                updateCharCount();
            }
        });

        function togglePreview() {
            const previewContent = document.getElementById('preview-content');
            const previewToggle = document.getElementById('preview-toggle');

            if (previewContent.classList.contains('hidden')) {
                previewContent.classList.remove('hidden');
                previewToggle.textContent = 'Sembunyikan Pratinjau';
                // Update preview content
                const replyTextarea = document.getElementById('reply');
                if (replyTextarea) {
                    previewContent.textContent = replyTextarea.value || 'Balasan Anda akan muncul di sini...';
                }
            } else {
                previewContent.classList.add('hidden');
                previewToggle.textContent = 'Tampilkan Pratinjau';
            }
        }
    </script>
</x-app-layout>
