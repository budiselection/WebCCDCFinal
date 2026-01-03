<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class TalentIncubator extends Controller
{
    public function index(Request $request)
    {
    // Ambil parameter filter
        $filters = $request->only(['search', 'skill', 'type']);

        // Bangun query dengan relasi
        $users = User::with(['achievements', 'skills'])
            ->when($filters['search'] ?? null, fn($q, $search) =>
                $q->where('name', 'like', "%{$search}%")
            )
            ->when($filters['skill'] ?? null, fn($q, $skill) =>
                $q->whereHas('skills', fn($s) =>
                    $s->where('name', 'like', "%{$skill}%")
                )
            )
            ->when($filters['type'] ?? null, fn($q, $type) =>
                $q->whereHas('skills', fn($s) =>
                    $s->where('type', $type)
                )
            )
            ->get();

        // Kirim data ke view
        return view('User.Achievement.tallent', compact('users', 'filters'));
    }
}