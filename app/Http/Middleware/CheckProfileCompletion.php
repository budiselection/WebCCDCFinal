<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ProfileHelper;

class CheckProfileCompletion
{
public function handle(Request $request, Closure $next)
{
  $user = Auth::user();

        if ($user && !$this->isProfileComplete($user)) {
            // Izinkan akses ke edit & update profil
            if ($request->routeIs('user.profile.edit') || $request->routeIs('user.profile.update')) {
                return $next($request);
            }

            // Kalau dashboard, tampilkan popup/flash
            if ($request->routeIs('user.dashboard')) {
                session()->flash('warning', 'Harap lengkapi profil terlebih dahulu.');
                session()->flash('redirect_to', route('user.profile.edit'));
                return $next($request);
            }

            // Selain itu, redirect ke dashboard
            return redirect()
                ->route('user.dashboard')
                ->with('warning', 'Harap lengkapi profil terlebih dahulu.')
                ->with('redirect_to', route('user.profile.edit'));
        }

        return $next($request);
    }

   private function isProfileComplete($user)
{
    // Cek role
    if ($user->role === 'umum') {
        return !empty($user->name) 
            && !empty($user->email) 
            && !empty($user->no_hp) 
            && !empty($user->gender) 
            && !empty($user->alamat) ; // wajib utk umum
    }

    if ($user->role === 'mahasiswa') {
        return !empty($user->name) 
            && !empty($user->email) 
            && !empty($user->no_hp) 
            && !empty($user->gender) 
            && !empty($user->alamat) 
            && !empty($user->nim) 
            && !empty($user->jurusan); // wajib utk mahasiswa
    }
    if ($user->role === 'alumni') {
        return !empty($user->name) 
            && !empty($user->email) 
            && !empty($user->no_hp) 
            && !empty($user->gender) 
            && !empty($user->alamat) 
            && !empty($user->nim) 
            && !empty($user->jurusan)
            && !empty($user->graduation_year); 
    }
    
    return false;
}
}