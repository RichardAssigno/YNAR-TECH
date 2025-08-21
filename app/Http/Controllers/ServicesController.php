<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index(){

        return view('services.index', [

            'title' => 'Nos Services',

        ]);

    }

    public function photosvideos(){

        return view('services.photosvideos.index', [

            'title' => 'Photos et Videos',

        ]);

    }

    public function imprimerie(){

        return view('services.imprimerie.index', [

            'title' => 'Imprimerie',

        ]);

    }

    public function infographie(){

        return view('services.infographie.index', [

            'title' => 'Infographie',

        ]);

    }

    public function informatique(){

        return view('services.informatique.index', [

            'title' => 'Informatique',

        ]);

    }


}
