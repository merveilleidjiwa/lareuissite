<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Support\Acces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function loginForm()
    {
        if (Acces::connecte('admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withInput($request->only('email'))->with('error', 'Identifiants incorrects.');
        }

        $request->session()->regenerate();
        Acces::connecter('admin', $admin->id, $admin->name);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Acces::deconnecter('admin');
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
