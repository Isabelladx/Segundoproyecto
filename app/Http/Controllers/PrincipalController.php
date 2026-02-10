<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrincipalController extends Controller
{
    public function index(){
        //return "Bienvenido a la pagina principal";
        return view("principal");
    }
}
