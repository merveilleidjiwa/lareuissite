<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function profil()
    {
        return view('client.dashboard.profil');
    }

    public function livreur()
    {
        $isActive = false;
        if (session('role') === 'livreur' && session()->has('user_id')) {
            $livreur = \Illuminate\Support\Facades\DB::table('livreurs')->where('id', session('user_id'))->first();
            if ($livreur) {
                $isActive = (bool) $livreur->is_active;
            }
        }
        
        return view('client.dashboard.livreur', compact('isActive'));
    }

    public function vendeur()
    {
        return view('client.dashboard.vendeur');
    }

    public function vip()
    {
        return view('client.dashboard.vip');
    }
}
