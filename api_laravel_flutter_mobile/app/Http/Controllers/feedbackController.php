<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;


class feedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validation des données entrantes
        $request->validate([
            'etudiant_id' => 'required|exists:users,id',
            'event_id' => 'nullable|exists:events,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'rating' => 'required|integer|min:1|max:5',
            'reviews' => 'nullable|string',
            'reviewed_by' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        // Création du feedback
        $feedback = new Feedback([
            'etudiant_id' => $request->etudiant_id,
            'event_id' => $request->event_id,
            'appointment_id' => $request->appointment_id,
            'ratings' => $request->rating,
            'reviews' => $request->reviews,
            'reviewed_by' => $request->reviewed_by,
            'status' => $request->status,
        ]);

        // Sauvegarde du feedback
        $feedback->save();

        // Retour d'une réponse appropriée
        return response()->json(['message' => 'Feedback added successfully', 'feedback' => $feedback], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
