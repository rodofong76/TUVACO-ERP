<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return "Bienvenido al Dashboard de TUVACO ERP";
    }
}
