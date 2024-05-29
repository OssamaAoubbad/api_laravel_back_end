<?php

// app/Http/Controllers/ConversationController.php
namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // app/Http/Controllers/ConversationController.php
    public function index(Request $request)
    {
        $user = $request->user();
    
        $conversations = Conversation::where('conseiller_id', $user->id)
            ->orWhere('etudiant_id', $user->id)
            ->with(['conseiller', 'etudiant', 'messages'])
            ->get()
            ->map(function ($conversation) use ($user) {
                $conversation->name = $conversation->conseiller_id == $user->id 
                    ? $conversation->etudiant->name 
                    : $conversation->conseiller->name;
                $conversation->profile_photo_url = $conversation->conseiller_id == $user->id 
                    ? $conversation->etudiant->profile_photo_url 
                    : $conversation->conseiller->profile_photo_url;
                $conversation->last_message = $conversation->messages->last()->content ?? '';
                $conversation->unread_count = $conversation->messages->where('seen', false)
                    ->where('sender_id', '!=', $user->id)
                    ->count();
                return $conversation;
            });
    
        return response()->json($conversations);
    }
    


    public function store(Request $request)
    {
        $request->validate([
            'conseiller_id' => 'required|exists:users,id',
            'etudiant_id' => 'required|exists:users,id',
        ]);

        $conversation = Conversation::create([
            'conseiller_id' => $request->conseiller_id,
            'etudiant_id' => $request->etudiant_id,
        ]);

        return response()->json($conversation, 201);
    }

    // app/Http/Controllers/ConversationController.php

public function destroy($id)
{
    $conversation = Conversation::find($id);

    if (!$conversation) {
        return response()->json(['message' => 'Conversation not found'], 404);
    }

    $conversation->delete();

    return response()->json(['message' => 'Conversation deleted successfully'], 200);
}

}
