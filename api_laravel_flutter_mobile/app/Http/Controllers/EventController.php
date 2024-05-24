<?php

namespace App\Http\Controllers;
use App\Models\Event;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
{
    $user = Auth::user();
    $events = Event::all();

    $events = $events->map(function ($event) use ($user) {
        // Vérifier si l'utilisateur est inscrit à l'événement
        $event->is_registered = $event->users->contains($user->id);
        return $event;
    });

    return response()->json($events);
}

    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Valider les données du formulaire
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after_or_equal:start_time',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        // Créer un nouvel événement
        $event = new Event();
        $event->title = $request['title'];
        $event->description = $request['description'];
        $event->start_date = $request['start_date'];
        $event->end_date = $request['end_date'];
        $event->start_time = $request['start_time'];
        $event->end_time = $request['end_time'];
        $event->location = $request['location'];
        $event->image = $request['image'];


        // Associer l'ID de l'administrateur actuellement connecté à l'événement
        $event->admin_id = $request['admin_id'];
        $event->save();
        return redirect()->route('event')->with('success', 'Event added successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['error' => 'Event not found'], 404);
        }
        return response()->json($event);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
{
    $event = Event::findOrFail($id);
    return view('edit', compact('event'));
}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'start_time' => 'nullable|date_format:H:i',
        'end_time' => 'nullable|date_format:H:i|after_or_equal:start_time',
        'location' => 'nullable|string|max:255',
        'image' => 'nullable|image|max:2048',
    ]);

    $event = Event::findOrFail($request->id);
    $event->update($request->all());

    return redirect()->route('event', $request->id)->with('success', 'Event updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event)
{
    $event->delete();
    return redirect()->back()->with('success', 'Event deleted successfully');
}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getEvents()
    {
          // Récupérer tous les events avec les informations sur les étudiants et les conseillers associés
          $events = Event::with(['users'])->get();
    
          // Renvoyer les données à la vue
          return view('events.event')->with('events', $events);
    }


/**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // Dans votre contrôleur
public function showCalendar(Request $request)
{
 
  if($request->ajax()) {  
    $data = Event::whereDate('start_date', '>=', $request->start)
        ->whereDate('end_date',   '<=', $request->end)
        ->get(['id', 'title', 'start_date', 'end_date']);
    return response()->json($data);
}

}
/**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   // Dans votre contrôleur
public function showCalenderier()
{
       $events = Event::all();
    return view('calendar.calendar', compact('events'));
}

public function calendarEvents(Request $request)
{
    switch ($request->type) {
        case 'create':
            $event = Event::create([
                'title' => $request->event_name,
                'start_date' => $request->event_start,
                'end_date' => $request->event_end,
            ]);
            return response()->json($event);
            break;

        case 'edit':
            $event = Event::find($request->id);
            $event->title = $request->event_name;
            $event->start_date = $request->event_start;
            $event->end_date = $request->event_end;
            $event->save();
            return response()->json($event);
            break;

        case 'delete':
            $event = Event::find($request->id);
            $event->delete();
            return response()->json($event);
            break;

        default:
            return response()->json(['error' => 'Invalid operation type']);
            break;
    }
}

}
