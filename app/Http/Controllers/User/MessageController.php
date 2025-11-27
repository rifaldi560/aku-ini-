<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Conversation;
use App\Models\Message;

class MessageController extends Controller
{
    /**
     * Menampilkan daftar conversation user.
     * Rute: GET /messages
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $conversations = $user->conversations()
            ->with(['latestMessage', 'messages' => function($query) {
                $query->where('sender_type', 'admin')
                      ->whereNull('read_at')
                      ->select('conversation_id');
            }])
            ->orderBy('last_message_at', 'desc')
            ->paginate(10);

        return view('user.messages.index', compact('conversations'));
    }

    /**
     * Menampilkan form untuk membuat conversation baru.
     * Rute: GET /messages/create
     */
    public function create()
    {
        return view('user.messages.create');
    }

    /**
     * Menyimpan conversation dan pesan pertama.
     * Rute: POST /messages
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Create conversation
        $conversation = Conversation::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'last_message_at' => now(),
        ]);

        // Create first message
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'sender_type' => 'user',
            'message' => $request->message,
        ]);

        return redirect()->route('user.messages.show', $conversation)->with('success', 'Pesan Anda telah dikirim ke admin. Kami akan segera merespons.');
    }

    /**
     * Menampilkan detail conversation (chat interface).
     * Rute: GET /messages/{conversation}
     */
    public function show(Conversation $conversation)
    {
        // Pastikan user hanya bisa melihat conversationnya sendiri
        if ($conversation->user_id !== Auth::id()) {
            abort(403);
        }

        // Mark admin messages as read
        $conversation->markAsReadForUser();

        // Load messages with sender info
        $messages = $conversation->messages()->with('sender')->get();

        return view('user.messages.show', compact('conversation', 'messages'));
    }

    /**
     * Mengirim pesan baru dalam conversation.
     * Rute: POST /messages/{conversation}/send
     */
    public function sendMessage(Request $request, Conversation $conversation)
    {
        // Pastikan user hanya bisa mengirim ke conversationnya sendiri
        if ($conversation->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        // Create new message
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'sender_type' => 'user',
            'message' => $request->message,
        ]);

        // Update conversation last_message_at
        $conversation->update(['last_message_at' => now()]);

        return redirect()->route('user.messages.show', $conversation)->with('success', 'Pesan terkirim!');
    }
}
