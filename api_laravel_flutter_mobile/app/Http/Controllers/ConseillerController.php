<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Conseiller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ConseillerController extends Controller
{
    /**
     * Display a listing of all conseillers.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $conseillers = Conseiller::with('user')->get();
        return response()->json($conseillers);
    }

    /**
     * Register a new conseiller and user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     // Méthode pour afficher le formulaire d'ajout de conseiller
     public function create()
     {
         return view('conseillers.create');
     }
 
     // Méthode pour enregistrer un nouveau conseiller
     public function store(Request $request)
     {
         $request->validate([
             'name' => 'required|string|max:255',
             'email' => 'required|string|email|max:255|unique:users',
             'password' => 'required|string|min:8',
         ]);
 
         $user = User::create([
             'name' => $request->name,
             'email' => $request->email,
             'password' => Hash::make($request->password),
             'type' => 'conseiller', // Assurez-vous que 'type' correspond au rôle de conseiller
         ]);
 
         Conseiller::create([
             'cons_id' => $user->id,
         ]);
 
         return redirect()->route('conseiller')->with('success', 'Conseiller ajouté avec succès');
     }
    /**
     * Login a conseiller.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'type' => 'conseiller'])) {
            $request->session()->regenerate();
            return response()->json(Auth::user(), 200);
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    /**
     * Logout a conseiller.
     *
     * @return \Illuminate\Http\Response
     */
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return response()->json(['message' => 'Successfully logged out'], 200);
    }

    /**
     * Display the specified conseiller.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $conseiller = Conseiller::with('user')->find($id);
        if (!$conseiller) {
            return response()->json(['message' => 'Conseiller not found'], 404);
        }
        return response()->json($conseiller);
    }

    /**
     * Update the specified conseiller.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    
   
public function update(Request $request, $id)
{
    // Récupérer le conseiller
    $conseiller = Conseiller::where('cons_id', $id)->first();
    
    // Vérifier si le conseiller existe
    if (!$conseiller) {
        Session::flash('error', 'Conseiller non trouvé.');
        return redirect()->back();
    }

    // Récupérer l'utilisateur associé au conseiller
    $user = User::find($conseiller->cons_id);
    
    // Vérifier si l'utilisateur existe
    if (!$user) {
        Session::flash('error', 'Utilisateur non trouvé.');
        return redirect()->back();
    }

    // Mettre à jour les informations de l'utilisateur
    $user->update([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        // Mettez à jour le mot de passe si nécessaire
        'password' => Hash::make($request->input('password')),
    ]);

    // Mettre à jour les autres informations du conseiller
    $conseiller->update([
        // Mettez à jour les autres champs du conseiller si nécessaire
    ]);

    // Afficher un message de succès
    Session::flash('success', 'Conseiller mis à jour avec succès.');

    // Rediriger vers la page du conseiller avec un message de succès
   // return redirect()->route('conseiller', ['id' => $conseiller->id])->with('success', 'Conseiller mis à jour avec succès.');
    return redirect()->route('conseiller', ['id' => $conseiller->id])->with('success', 'Conseiller mis à jour avec succès.');

}
    /**
     * Remove the specified conseiller from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)

    {

        $conseiller = Conseiller::where('cons_id', $id)->first();
        $user = User::find($conseiller->cons_id);

        if (!$user) {
            Session::flash('error', 'Utilisateur non trouvé.');
            return redirect()->back();        }
    
        $user->delete();
        $conseiller->delete();
        return redirect()->route('conseiller')->with('success', 'Conseiller deleted successfully');
    }
    
}
