<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Administrator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdministratorController extends Controller
{
     public function showLogin()  
    { 
        return view('Auth.AuthAdmin.adminLogin');
    }

    public function login(Request $request)
    {
        $request->validate([
        'login'    => 'required|string',
        'password' => 'required|string|min:6',
    ]);

    $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    // gunakan guard admin + redirect yang benar
    if (Auth::guard('admin')->attempt([$field => $request->login, 'password' => $request->password])) {
        return redirect()->route('admin.dashboard');  // atau '/admin/dashboard'
    }

    return back()->withErrors(['login' => 'Username / email atau password salah.']);
        // $text->validate(['email'=>'required|email','password'=>'required']);
        // if (Auth::guard('admin')->attempt($text->only('email','password'))) {
        //     return redirect()->intended(route('admin.dashboard'))->with('status', 'Login successful!');
        // }
        // return back()->withErrors(['email'=>'Email atau password salah.']);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        session()->invalidate();
        return redirect()->route('admin.login');
    }

    public function showRegister()
    {
        return view('Auth.AuthAdmin.adminRegister');
    }

    public function register(Request $request)
    {
        // $request->validate([
        //     'name'       => 'required|string|max:100',
        //     'no_pegawai' => 'required|string|max:20|unique:administrators,no_pegawai',
        //     'gender'     => 'required|in:L,P',
        //     'email'      => 'required|email|unique:administrators,email',
        //     'no_hp'      => 'required|string|max:15',
        //     'alamat'     => 'nullable|string',
        //     'password'   => 'required|string|min:6|confirmed',
        // ]);

        // $admin = Administrator::create([
        //     'name'       => $request->name,
        //     'no_pegawai' => $request->no_pegawai,
        //     'gender'     => $request->gender,
        //     'email'      => $request->email,
        //     'no_hp'      => $request->no_hp,
        //     'alamat'     => $request->alamat,
        //     'password'   => Hash::make($request->password),
        // ]);
        // Auth::guard('admin')->login($admin);

        // return redirect()->route('admin.login')->with('success', 'Admin baru berhasil dibuat');
    }
}