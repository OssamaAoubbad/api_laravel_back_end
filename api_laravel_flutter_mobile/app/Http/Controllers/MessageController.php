<?php

// app/Http/Controllers/MessageController.php
// app/Http/Controllers/MessageController.php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index($conversationId)
    {
        $user = auth()->user();
        $messages = Message::where('conversation_id', $conversationId)
            ->with('sender')
            ->get();

        // Mark messages as seen if the current user is not the sender
        foreach ($messages as $message) {
            if ($message->sender_id !== $user->id && !$message->seen) {
                $message->seen = true;
                $message->save();
            }
        }

        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'content' => 'required|string',
        ]);

        $message = Message::create([
            'conversation_id' => $request->conversation_id,
            'sender_id' => $request->user()->id,
            'content' => $request->content,
        ]);

        return response()->json($message, 201);
    }
}

