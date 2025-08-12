<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller as ControllersController;
use Illuminate\Http\Controller;

class HomeController extends ControllersController
{
    public function index()
    {
        return view('welcome');
    }
}