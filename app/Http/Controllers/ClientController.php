<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $slides = \Illuminate\Support\Facades\DB::table('slides')->where('statut', 'actif')->get();
        $categories = \App\Models\Category::all();
        return view('index', compact('slides', 'categories'));
    }

    public function apropos()
    {
        return view('client.apropos');
    }

    public function contact()
    {
        return view('client.contact');
    }
}
