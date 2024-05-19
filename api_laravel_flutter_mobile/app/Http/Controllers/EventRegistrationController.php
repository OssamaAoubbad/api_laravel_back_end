<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventRegistrationController extends Controller
{
    public function register(Request $request, $eventId)
    {
        $user = Auth::user();
        $event = Event::find($eventId);

        if (!$event) {
            return response()->json(['error' => 'Event not found'], 404);
        }

        // Vérifier si l'utilisateur est déjà inscrit à l'événement
        if ($event->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'Already registered for the event'], 200);
        }

        // Attacher l'utilisateur à l'événement
        $event->users()->attach($user->id);

        return response()->json(['message' => 'Successfully registered for the event'], 200);
    }

    public function unregister(Request $request, $eventId)
    {
        $user = Auth::user();
        $event = Event::find($eventId);

        if (!$event) {
            return response()->json(['error' => 'Event not found'], 404);
        }

        // Détacher l'utilisateur de l'événement
        $event->users()->detach($user->id);

        return response()->json(['message' => 'Successfully unregistered from the event'], 200);
    }

    public function remove($eventId, $userId)
{
    $event = Event::findOrFail($eventId);
    $user = User::findOrFail($userId);

    // Vérifiez si l'utilisateur est un étudiant et inscrit à l'événement
    if ( $event->users()->find($userId)) {
        $event->users()->detach($userId);
        return back()->with('success', 'Student has been removed from the event.');
    }

    return back()->with('error', 'Student is not registered for this event or is not an eligible student.');
}

}
