<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SesiController extends Controller
{
    function index()
    {
        return view('login');
    }

    function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($infologin)) {
            if (Auth::user()->role == 'admin') {
                return redirect('admin');
            } elseif (Auth::user()->role == 'provider') {
                return redirect('admin/provider');
            } elseif (Auth::user()->role == 'member') {
                return redirect('admin/member');
            }
        } else {
            return back()->withErrors([
                'loginError' => 'Email atau password salah'
            ])->withInput();
        }
    }

    function logout()
    {
        Auth::logout();
        return redirect('');
    }
}
