<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Appointments;
use App\Models\Etudiant;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\Conseiller;



use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //get  appointments upcoming ,etudiant 
        $etudiant=User::where('type','etudiant')->get();
        $appointments=Appointments::where('status','upcoming')->get();
// Obtenez la date d'aujourd'hui
$dateAujourdhui = Carbon::now();

// Sélectionnez les événements à venir dont la date de début est supérieure à aujourd'hui
$events = Event::where('start_date', '>', $dateAujourdhui)->get();
$feedback=Feedback::all();
$conseiller=User::where('type','conseiller')->get();
        return view('dashboard')->with(['etudiant'=>$etudiant,'appointments'=>$appointments,'events'=>$events,'feedback'=>$feedback,'conseiller'=>$conseiller]);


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
        //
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
