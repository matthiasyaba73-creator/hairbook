<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

public function verifyPassword(Request $request)
{
    $request->validate([
        'first_name' => 'required|string',
        'last_name' => 'required|string',
        'password' => 'required|string',
    ]);

    // Log des données reçues
    \Log::info('Tentative de connexion admin', [
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
    ]);

    // Rechercher l'utilisateur
    $user = User::where('first_name', $request->first_name)
                ->where('last_name', $request->last_name)
                ->where('role', 'admin')
                ->first();

    \Log::info('Utilisateur trouvé ?', ['found' => $user ? 'oui' : 'non']);

    if (!$user) {
        \Log::warning('Admin non trouvé');
        return back()->with('error', 'Identifiants incorrects.');
    }

    // Vérifier le mot de passe
    \Log::info('Vérification du mot de passe');
    if (!Hash::check($request->password, $user->password)) {
        \Log::warning('Mot de passe incorrect pour ' . $user->email);
        return back()->with('error', 'Mot de passe incorrect.');
    }

    // Session admin
    \Log::info('Connexion réussie pour ' . $user->email);
    
    Session::put('admin_authenticated', true);
    Session::put('admin_name', $user->first_name . ' ' . $user->last_name);
    Session::put('admin_id', $user->id);

    // Vérifier que la session est bien enregistrée
    \Log::info('Session admin :', [
        'admin_authenticated' => Session::get('admin_authenticated'),
        'admin_name' => Session::get('admin_name'),
    ]);

    return redirect()->route('admin.index')
        ->with('success', 'Bienvenue ' . $user->first_name . ' !');
}
public function logout()
{
    session()->forget('admin_authenticated');
    session()->forget('admin_name');
    session()->forget('admin_id');
    
    return redirect()->route('admin.login')
        ->with('success', 'Vous avez été déconnecté.');
}
}