<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Etudiant;
use App\Models\Conseiller;
use App\Models\Appointments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $details = null;
        $conseillerData = null;
        $appointments = null;

        if ($user->type === 'etudiant') {
            $details = $user->etudiant;

            // Fetch all conseillers
            $conseillers = User::where('type', 'conseiller')->get();
            $conseillerData = Conseiller::all();

            // Fetch today's appointments for the student
            $date = now()->format('Y-m-d');
            $appointments = Appointments::where('etudiant_id', $user->id)->where('date', $date)->get();

            // Collect etudiant data and all conseiller details
            foreach ($conseillerData as $data) {
                foreach ($conseillers as $info) {
                    if ($data['cons_id'] == $info['id']) {
                        $data['conseiller_name'] = $info['name'];
                        $data['conseiller_profile'] = $info['profile_photo_url'];
                        if ($appointments) {
                            foreach ($appointments as $appointment) {
                                if ($appointment['cons_id'] == $info['id']) {
                                    $data['appointments'][] = $appointment;
                                }
                            }
                        }
                    }
                }
            }
        } elseif ($user->type === 'conseiller') {
            $details = $user->conseiller;

            // Fetch today's appointments for the conseiller
            $date = now()->format('Y-m-d');
            $appointments = Appointments::where('cons_id', $user->id)->where('date', $date)->get();

            // Fetch all étudiants
            $etudiants = User::where('type', 'etudiant')->get();
            $etudiantData = Etudiant::all();

            // Collect conseiller data and all étudiant details
            foreach ($etudiantData as $data) {
                foreach ($etudiants as $info) {
                    if ($data['etudiant_id'] == $info['id']) {
                        $data['etudiant_name'] = $info['name'];
                        $data['etudiant_profile'] = $info['profile_photo_url'];
                        if ($appointments) {
                            foreach ($appointments as $appointment) {
                                if ($appointment['etudiant_id'] == $info['id']) {
                                    $data['appointments'][] = $appointment;
                                }
                            }
                        }
                    }
                }
            }

            $conseillerData = $etudiantData; // Assign étudiant data to conseillerData for response
        }

        return response()->json([
            'user' => $user,
            'details' => $details,
            'conseillers' => $conseillerData,
            'appointments' => $appointments,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $user->update($request->only('name', 'email'));

        if ($user->type === 'etudiant') {
            $user->etudiant->update($request->only('phone_number', 'gender', 'date_of_birth'));
        } elseif ($user->type === 'conseiller') {
            $user->conseiller->update($request->only('phone_number', 'gender', 'date_of_birth'));
        }

        return response()->json(['message' => 'Profile updated successfully']);
    }

    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $path = $file->store('profile_photos', 'public');

            $user->profile_photo_url = $path;
            $user->save();
        }

        return response()->json(['message' => 'Profile photo updated successfully', 'profile_photo_url' => $user->profile_photo_url]);
    }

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

        return $user->createToken($request->email)->plainTextToken;
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'type' => 'etudiant',
            'password' => Hash::make($request->password),
        ]);

        Etudiant::create([
            'etudiant_id' => $user->id,
            'status' => 'active',
        ]);

        return $user;
    }

    public function logout()
    {
        $user = Auth::user();
        $user->currentAccessToken()->delete();

        return response()->json(['success' => 'Logout successfully!'], 200);
    }

    public function getConseiller()
    {
        $conseillers = User::with('conseiller')->where('type', 'conseiller')->get();
        return response()->json(['conseillers' => $conseillers]);
    }
}
