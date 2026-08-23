<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::all();
        return view('client.produits.index', compact('categories'));
    }

    public function promos()
    {
        return view('client.promos.index');
    }
}
