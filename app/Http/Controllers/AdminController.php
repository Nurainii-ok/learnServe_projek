<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin');
    }

    public function provider()
    {
        return view('provider');
    }

    public function member()
    {
        // Member diarahkan ke halaman website utama
        return view('welcome');
    }
}
