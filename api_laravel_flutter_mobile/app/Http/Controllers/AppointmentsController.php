<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Conseiller;
use Illuminate\Http\Request;
use App\Models\Appointments;
use Illuminate\Support\Facades\Auth;

class AppointmentsController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $appointments = Appointments::where('etudiant_id', Auth::user()->id)->get();
        $conseillers = User::where('type', 'conseiller')->get();
        
        foreach ($appointments as $appointment) {
            foreach ($conseillers as $conseiller) {
                $details = $conseiller->conseiller;
                if ($appointment->cons_id == $conseiller->id) {
                    $appointment['conseiller_name'] = $conseiller->name;
                    $appointment['conseiller_profile'] = $conseiller->profile_photo_url;
                    $appointment['category'] = $details->category ?? 'No Category'; // Assurez-vous d'inclure la catégorie
                }
            }
        }
    
        return response()->json($appointments); // Retourne les données en format JSON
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
        $appointment=new Appointments();
        $appointment->etudiant_id= Auth::user()->id;
        $appointment->cons_id=$request->get('conseiller_id');
        $appointment->date=$request->get('date');
        $appointment->day=$request->get('day');
        $appointment->time=$request->get('time');
        $appointment->status='upcoming';
        $appointment->save();
         return response()->json(['success'=>'new Appointment has been made successfuly'],200);


        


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
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getAppointments()
    {
         // Récupérer tous les rendez-vous avec les informations sur les étudiants et les conseillers associés
         $appointments = Appointments::with(['etudiant', 'conseiller'])->get();
    
    // Renvoyer les données à la vue
    return view('appointments.appointment')->with('appointments', $appointments);
    }
}
