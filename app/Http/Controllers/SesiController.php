<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'required',
            'remember' => 'nullable|boolean', // Validasi checkbox remember
        ], [
            'name.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $infoLogin = [
            'name' => $request->name,
            'password' => $request->password,
        ];

        // Argumen kedua pada attempt() adalah boolean untuk "Remember Me"
        if (Auth::attempt($infoLogin, $request->boolean('remember'))) {

            // Best practice: Regenerasi session untuk mencegah session fixation attack
            $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {
                return redirect('pos/index');
            } elseif (Auth::user()->role == 'user') {
                return redirect('pos');
            }
        } else {
            // Gunakan redirect()->back() agar user kembali ke halaman sebelumnya dengan error
            return redirect()->back()
                ->withErrors(['name' => 'Username dan password tidak ada di sistem'])
                ->withInput();
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('');
    }
}
