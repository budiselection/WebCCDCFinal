<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class TalentIncubatorController extends Controller
{
    /**
     * Tampilkan semua talent (mahasiswa, alumni, umum) - untuk publik tanpa login
     */
    public function publicIndex(Request $request)
    {
        // Ambil input filter
        $filters = $request->only(['search', 'skill', 'type']);

        // Query utama: ambil user dengan relasi achievements & skills
        $users = User::with(['achievements', 'skills'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('jurusan', 'like', "%{$search}%");
            })
            ->when($filters['skill'] ?? null, function ($query, $skill) {
                $query->whereHas('skills', function ($q) use ($skill) {
                    $q->where('skills.name', 'like', "%{$skill}%");
                });
            })
            ->when($filters['type'] ?? null, function ($query, $type) {
                $query->whereHas('skills', function ($q) use ($type) {
                    $q->where('skills.type', $type);
                });
            })
            ->whereNotNull('is_active') // opsional: hanya tampilkan user aktif
            ->paginate(9);

        // Kirim data ke view talent incubator publik
        return view('User.Achievement.talents', compact('users', 'filters'));
    }

    /**
     * Tampilkan semua talent (mahasiswa, alumni, umum) - versi lama
     */
    public function index(Request $request)
    {
        // Ambil input filter
        $filters = $request->only(['search', 'skill', 'type']);

        // Query utama: ambil user dengan relasi achievements & skills
        $users = User::with(['achievements', 'skills'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('jurusan', 'like', "%{$search}%");
            })
            ->when($filters['skill'] ?? null, function ($query, $skill) {
                $query->whereHas('skills', function ($q) use ($skill) {
                    $q->where('skills.name', 'like', "%{$skill}%");
                });
            })
            ->when($filters['type'] ?? null, function ($query, $type) {
                $query->whereHas('skills', function ($q) use ($type) {
                    $q->where('skills.type', $type);
                });
            })
            ->whereNotNull('is_active') // opsional: hanya tampilkan user aktif
            ->get();

        // Kirim data ke view
        return view('views.admin.dashboard', compact('users', 'filters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}