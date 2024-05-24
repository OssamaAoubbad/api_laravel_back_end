<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = User::where('type', 'etudiant')->get();
        return view('etudiants.index', compact('etudiants'));
    }

    public function edit(User $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, User $etudiant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $etudiant->name = $request->name;
        $etudiant->email = $request->email;
        if ($request->filled('password')) {
            $etudiant->password = Hash::make($request->password);
        }
        $etudiant->save();

        return redirect()->route('etudiants.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(User $etudiant)
    {
        $etudiant->delete();
        return redirect()->route('etudiants.index')->with('success', 'Student deleted successfully.');
    }
}



