<?php

namespace App\Helpers;

class ProfileHelper
{
    public static function isProfileComplete($user)
    {
        if (!$user) return false;

        // field wajib umum
        if (!$user->gender || !$user->alamat) {
            return false;
        }

        if ($user->role === 'Umum') {
            // Tidak perlu nim & jurusan
            return true;
        } elseif ($user->role === 'Mahasiswa') {
            if (!$user->nim || !$user->jurusan) {
                return false;
            }
            return true;
        }

        return true;
    }
}