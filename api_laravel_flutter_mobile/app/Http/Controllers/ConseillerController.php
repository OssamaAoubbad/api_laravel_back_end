<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Conseiller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;  
use App\Models\Calendar;// Correct use statement for DB


class ConseillerController extends Controller
{
    public function index()
    {
        $conseillers = User::where('type', 'conseiller')->with('conseiller')->get();
        return view('conseillers.index', compact('conseillers'));
    }

    public function create()
    {
        return view('conseillers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'bio' => 'required|string',
        ]);

        // Begin a transaction to ensure both user and conseiller are created successfully
        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => 'conseiller',
            ]);

            $conseiller = Conseiller::create([
                'cons_id' => $user->id,
                'category' => 'Default Category',
                'etudiants' => 0,
                'experience' => 0,
                'bio_data' => $request->bio,
                'status' => 'Active',
            ]);


            
            // Use CalendarController to create default calendar
            $calendarController = new CalendarController();
            $calendarController->createDefaultCalendar($user->id);

            DB::commit(); // Commit the transaction
            return redirect()->route('conseillers.index')->with('success', 'Conseiller ajouté avec succès');
        } catch (\Exception $e) {
            DB::rollBack(); // Roll back the transaction on error
            return redirect()->route('conseillers.index')->with('error', 'Erreur lors de l\'ajout du conseiller: ' . $e->getMessage());
        }
    }


    public function edit($id)
    {
        $conseiller = User::with('conseiller')->find($id);
        if (!$conseiller || $conseiller->type != 'conseiller') {
            return redirect()->route('conseillers.index')->with('error', 'Conseiller non trouvé.');
        }
        return view('conseillers.edit', compact('conseiller'));
    }

    public function update(Request $request, $id)
    {
        $conseiller = User::with('conseiller')->find($id);

        if (!$conseiller || $conseiller->type != 'conseiller') {
            return redirect()->route('conseillers.index')->with('error', 'Conseiller non trouvé.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $conseiller->id,
            'password' => 'nullable|string|min:8|confirmed',
            'bio' => 'required|string',
        ]);

        $conseiller->update([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->filled('password') ? Hash::make($request->input('password')) : $conseiller->password,
        ]);

        $conseiller->conseiller->update([
            'bio_data' => $request->input('bio'),
        ]);

        return redirect()->route('conseillers.index')->with('success', 'Conseiller mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $conseiller = User::with('conseiller')->find($id);
        if ($conseiller && $conseiller->type == 'conseiller') {
            $conseiller->conseiller->delete();
            $conseiller->delete();
        }

        return redirect()->route('conseillers.index')->with('success', 'Conseiller supprimé avec succès.');
    }
}
