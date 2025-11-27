<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Conversation;
use App\Models\Message;

class MessageController extends Controller
{
    /**
     * Menampilkan daftar semua pesan dari user dengan kemampuan balas langsung.
     * Rute: GET /admin/messages
     */
    public function index()
    {
        $messages = Message::with(['conversation.user'])
            ->where('sender_type', 'user')
            ->whereHas('conversation', function($query) {
                $query->where('status', 'active');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.messages.index', compact('messages'));
    }

    /**
     * Menampilkan detail conversation (chat interface).
     * Rute: GET /admin/messages/{conversation}
     */
    public function show(Conversation $conversation)
    {
        // Mark user messages as read
        $conversation->markAsReadForAdmin();

        // Load messages with sender info
        $messages = $conversation->messages()->with('sender')->get();

        return view('admin.messages.show', compact('conversation', 'messages'));
    }

    /**
     * Mengirim pesan admin ke conversation.
     * Rute: POST /admin/messages/{conversation}/reply
     */
    public function reply(Request $request, Conversation $conversation)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        // Create new message from admin
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'sender_type' => 'admin',
            'message' => $request->message,
        ]);

        // Update conversation last_message_at
        $conversation->update(['last_message_at' => now()]);

        return redirect()->route('admin.messages.show', $conversation)->with('success', 'Pesan berhasil dikirim ke user.');
    }

    /**
     * Balas pesan langsung dari index page.
     * Rute: POST /admin/messages/{message}/reply
     */
    public function replyToMessage(Request $request, Message $message)
    {
        $request->validate([
            'reply' => 'required|string|max:2000',
        ]);

        // Mark the original message as read
        $message->update(['read_at' => now()]);

        // Create new message from admin in the same conversation
        Message::create([
            'conversation_id' => $message->conversation_id,
            'sender_id' => Auth::id(),
            'sender_type' => 'admin',
            'message' => $request->reply,
        ]);

        // Update conversation last_message_at
        $message->conversation->update(['last_message_at' => now()]);

        return redirect()->route('admin.messages.index')->with('success', 'Balasan berhasil dikirim ke pelanggan.');
    }

    /**
     * Menutup conversation.
     * Rute: POST /admin/messages/{conversation}/close
     */
    public function close(Conversation $conversation)
    {
        $conversation->update(['status' => 'closed']);

        return redirect()->route('admin.messages.index')->with('success', 'Conversation berhasil ditutup.');
    }
}
