<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('client.auth.login');
    }

    public function login(Request $request)
    {
        // To be implemented for regular users
        return redirect()->back();
    }

    public function registerForm()
    {
        return view('client.auth.register');
    }

    public function register(Request $request)
    {
        // To be implemented
        return redirect()->back();
    }

    public function registerLivreurForm()
    {
        return view('client.auth.sign_up_livreur');
    }

    public function registerLivreur(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:livreurs,email',
            'phone' => 'required|string',
            'password' => 'required|string|min:6',
            'photo_id' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'photo_selfie' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $photoIdPath = null;
        if ($request->hasFile('photo_id')) {
            $file = $request->file('photo_id');
            $filename = time() . '_id_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/livreurs'), $filename);
            $photoIdPath = '/uploads/livreurs/' . $filename;
        }

        $photoSelfiePath = null;
        if ($request->hasFile('photo_selfie')) {
            $file = $request->file('photo_selfie');
            $filename = time() . '_selfie_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/livreurs'), $filename);
            $photoSelfiePath = '/uploads/livreurs/' . $filename;
        }

        \Illuminate\Support\Facades\DB::table('livreurs')->insert([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => \Illuminate\Support\Facades\Hash::make($request->input('password')),
            'photo_id' => $photoIdPath,
            'photo_selfie' => $photoSelfiePath,
            'is_active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('livreur.login')->with('success', 'Dès que votre profil sera confirmé vous pourrez accéder aux livraisons. Vous pouvez vous connecter pour suivre votre statut.');
    }

    public function loginLivreurForm()
    {
        return view('client.auth.sign_in_livreur');
    }

    public function loginLivreur(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $livreur = \Illuminate\Support\Facades\DB::table('livreurs')->where('email', $request->email)->first();
        
        if ($livreur && \Illuminate\Support\Facades\Hash::check($request->password, $livreur->password)) {
            // On le connecte de toute façon (le blocage d'accès est fait sur le dashboard)
            session(['user_id' => $livreur->id, 'role' => 'livreur', 'user_nom' => $livreur->name]);
            return redirect()->route('livreur');
        }

        return redirect()->back()->with('erreur', 'Identifiants incorrects.');
    }

    public function logout()
    {
        // To be implemented
        return redirect()->route('index');
    }
}
