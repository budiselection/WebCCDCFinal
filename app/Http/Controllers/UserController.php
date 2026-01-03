<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Mail\OtpMail;

class UserController extends Controller
{
     public function showLogin()      
    { 
        return view('Auth.userLogin'); 
    }
    public function showRegister()   {
         return view('Auth.register'); 
    }

    public function login(Request $request)
    {
    $request->validate([
        'login'    => 'required|string',
        'password' => 'required|string|min:3',
    ]);

    $fieldType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    if (Auth::attempt([$fieldType => $request->login, 'password' => $request->password, 'is_active' => 1])) {
        $request->session()->regenerate();
        return redirect()->intended('/user/dashboard'); // ⬅ fallback ke dashboard
    }

    return back()->withErrors([
        'login' => 'Login gagal. Periksa kembali email/username dan password.',
    ])->withInput($request->only('login'));
    }

    public function register(Request $request)
    {
      
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|min:3',
            'no_hp' => 'required|string|min:3',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:3|confirmed',
        ]);


        $otp = rand(100000, 999999);
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'username' => $request->username, 
            'no_hp'    => $request->no_hp, 
            'password' => Hash::make($request->password),
            'role'     => 'umum',
            'otp_code' => $otp,
            'is_active'=> 0,
            'otp_expires_at' => now()->addMinutes(5),
        ]);


       Mail::to($request->email)->send(new OtpMail($otp, $user));
        session(['user_id_otp' => $user->user_id]);
        return redirect()->route('user.auth.verify-otp.form'); // ke OTP form
    }
    public function showVerifyOtpForm()
    {
        return view('Auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = User::find(session('user_id_otp'));
        if(!$user) {
            return redirect()->route('user.register')->with('error','User tidak ditemukan.');
        }

        if($user->otp_code != $request->otp){
            return back()->withErrors(['otp'=>'Kode OTP salah']);    
        }
 
        if (!$user->otp_expires_at || $user->otp_expires_at->isPast()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kadaluarsa, silakan kirim ulang.']);
        }

       
        $user->update([
            'is_active' => 1,
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        Auth::guard('web')->login($user);
        return redirect()->route('user.dashboard'); // dashboard
    }
    public function resendOtp()
    {
        $user = User::find(session('user_id_otp'));
        if (!$user) {
            return redirect()->route('user.register')->with('error', 'User tidak ditemukan.');
        }

    $otp = rand(100000, 999999);
    $user->update([
        'otp_code' => $otp,
        'otp_expires_at' => now()->addMinutes(5),
    ]);
    Mail::to($user->email)->send(new OtpMail($otp, $user));  
    return back()->with('success', 'OTP baru sudah dikirim ke email Anda.');
  
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('home');
    }
}