<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Afficher le dashboard
    public function dashboard()
    {
        // Vérifier si l'utilisateur est connecté
        if (!session('user_id')) {
            return redirect()->route('home')
                ->with('error', 'Vous devez être connecté');
        }

        $user = User::find(session('user_id'));
        return view('dashboard', compact('user'));
    }

    // Gérer la connexion
    public function login(Request $request)
    {
        // Validation
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:6'
        ]);

        // Recherche de l'utilisateur
        $user = User::where('username', $credentials['username'])->first();

        // Vérification du mot de passe
        if ($user && Hash::check($credentials['password'], $user->password)) {
            // Stockage en session
            session([
                'user_id' => $user->id,
                'username' => $user->username
            ]);

            return redirect()->route('dashboard')
                ->with('success', 'Bienvenue ' . $user->username . ' !');
        }

        return back()
            ->withErrors(['login' => 'Identifiants incorrects'])
            ->withInput($request->only('username'));
    }

    // Gérer la déconnexion
    public function logout()
    {
        session()->flush();

        return redirect()->route('home')
            ->with('success', 'Vous êtes déconnecté');
    }
}
