<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    //
    public function home() {
        return view('welcome');
    }

    public function accueil() {
        return view('pages.accueil');
    }

    public function services() {
        return view('pages.services');
    }

    public function apropos(){
        return view('pages.apropos');
    }

}
