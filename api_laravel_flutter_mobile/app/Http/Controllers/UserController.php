<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Etudiant;
use App\Models\Conseiller;
use App\Models\Appointments;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $details = $user->etudiant;

        $conseillers = User::where('type', 'conseiller')->get();
        $conseillerData = Conseiller::all();

        $date = now()->format('n/j/Y');
        $appointment = Appointments::where('date', $date)->first();

        // Collect etudiant data and all conseiller details
        foreach ($conseillerData as $data) {
            foreach ($conseillers as $info) {
                if ($data['cons_id'] == $info['id']) {
                    $data['conseiller_name'] = $info['name'];
                    $data['conseiller_profile'] = $info['profile_photo_url'];
                    if (isset($appointment) && $appointment['cons_id'] == $info['id']) {
                        $data['appointments'] = $appointment;
                    }
                }
            }
        }

        return response()->json([
            'user' => $user,
            'details' => $details,
            'conseillers' => $conseillerData,
        ]);
    }
    /*

 $user = array(); //this will return a set of user and doctor data
        $user = Auth::user();
        $conseiller = User::where('type', 'conseiller')->get();
        $details = $user->user_details;
        $conseillerData = Doctor::all();
        //this is the date format without leading
        $date = now()->format('n/j/Y'); //change date format to suit the format in database

        //make this appointment filter only status is "upcoming"
        $appointment = Appointments::where('status', 'upcoming')->where('date', $date)->first();

        //collect user data and all doctor details
        foreach($conseillerData as $data){
            //sorting doctor name and doctor details
            foreach($conseiller as $info){
                if($data['con_id'] == $info['id']){
                    $data['conseiller_name'] = $info['name'];
                    $data['conseiller_profile'] = $info['profile_photo_url'];
                    if(isset($appointment) && $appointment['con_id'] == $info['id']){
                        $data['appointments'] = $appointment;
                    }
                }
            }
        }

        $user['conseiller'] = $conseillerData;
        $user['details'] = $details; //return user details here together with doctor list

        return $user; //return all data
    }





    */

    /**
     * Login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect'],
        ]);
    }

    $token = $user->createToken($request->email)->plainTextToken;

    return response()->json([
        'token' => $token,
        'type' => $user->type, // Assuming 'type' is a column in the 'users' table
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email
        ]
    ]);
}


    public function logout(Request $request)
    {
        $user = $request->user();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();

        return response()->json(['success' => 'Logout successfully!'], 200);
    }




    /**
     * registar.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required | string',
            'email' => 'required|email',
            'password' => 'required',
        ]);
      $user=User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'type'=>'etudiant',
        'password'=>Hash::make($request->password),

      ]);
      $userInfo=Etudiant::create([
        'etudiant_id'=>$user->id,
        'status'=>'active',

      ]);
      return $user;
       
    }

    public function getConseillers()
    {
        $conseillers = User::where('type', 'conseiller')->get();
        return response()->json($conseillers);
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
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function  getEtudiant(){
     //get  appointments upcoming ,etudiant 
      // Récupérer tous les utilisateurs de type étudiant avec leurs informations d'étudiant
      $etudiants = User::with('etudiant')->where('type', 'etudiant')->get();
    
      return view('etudiants.etudiant')->with(['etudiants' => $etudiants]);
   }
   /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function  getConseiller(){
        //get  appointments upcoming ,etudiant 
         // Récupérer tous les utilisateurs de type étudiant avec leurs informations d'étudiant
         $conseillers = User::with('conseiller')->where('type', 'conseiller')->get();
       
         return view('conseillers.index')->with(['conseillers' => $conseillers]);
      }

 /**
     * update favorite doctor list
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeFavDoc(Request $request)
    {

        $saveFav = Etudiant::where('etudiant_id',Auth::user()->id)->first();

        $conList = json_encode($request->get('favList'));

        //update fav list into database
        $saveFav->fav = $conList;  //and remember update this as well
        $saveFav->save();

        return response()->json([
            'success'=>'The Favorite List is updated',
        ], 200);
    }

    protected $fillable = [
        'name', 'email', 'password', 'type',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function conseiller()
    {
        return $this->hasOne(Conseiller::class, 'cons_id');
    }



       /**
     * logout.
     *
     * @return \Illuminate\Http\Response
     */

}
