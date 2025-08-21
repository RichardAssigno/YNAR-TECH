<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BoutiqueController extends Controller
{

    public function index(){

        return view('boutique.index', [

            'title' => 'Boutique',

        ]);

    }

    public function panier(){

        return view('boutique.panier', [

            'title' => 'Panier',

        ]);

    }

}
