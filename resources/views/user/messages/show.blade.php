{{-- resources/views/user/messages/show.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between bg-green-600 text-white px-4 py-3 shadow-lg">
            <div class="flex items-center space-x-3">
                <a href="{{ route('user.messages.index') }}" class="text-white hover:text-green-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white">Admin E-Laundry</h3>
                        <p class="text-xs text-green-100">Online</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <div class="text-xs text-green-100">
                    {{ $conversation->subject }}
                </div>
            </div>
        </div>
    </x-slot>

    <div class="flex flex-col h-screen bg-gray-100">
        {{-- Chat Messages Area --}}
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4" style="max-height: calc(100vh - 200px);">
            @forelse($messages as $message)
                @if($message->isFromUser())
                    {{-- User Message (Right Side) --}}
                    <div class="flex justify-end">
                        <div class="bg-green-500 text-white rounded-l-lg rounded-tr-lg px-4 py-2 max-w-xs lg:max-w-md shadow-md">
                            <p class="text-sm">{{ $message->message }}</p>
                            <p class="text-xs text-green-100 mt-1 flex justify-end">
                                {{ $message->created_at->format('H:i') }}
                                @if($message->isRead())
                                    <svg class="w-3 h-3 ml-1 text-green-200" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                @else
                                    <svg class="w-3 h-3 ml-1 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                @endif
                            </p>
                        </div>
                    </div>
                @else
                    {{-- Admin Message (Left Side) --}}
                    <div class="flex">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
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
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Selamat datang di Chat Admin!</h3>
                        <p class="text-gray-600 text-sm">Kirim pesan untuk mendapatkan bantuan dari admin E-Laundry kami.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Message Input Area --}}
        <div class="bg-white border-t border-gray-200 p-4">
            <form method="POST" action="{{ route('user.messages.send', $conversation) }}" class="flex items-end space-x-3">
                @csrf
                <div class="flex-1">
                    <textarea id="message-input" name="message" rows="1"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"
                              placeholder="Ketik pesan Anda..."
                              required
                              onkeydown="if(event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); this.form.submit(); }"
                              style="min-height: 48px; max-height: 120px;"></textarea>
                </div>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white p-3 rounded-lg transition-colors flex-shrink-0">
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
