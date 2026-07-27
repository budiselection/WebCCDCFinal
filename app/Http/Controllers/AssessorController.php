<?php

namespace App\Http\Controllers;
use App\Models\Assessor;

use Illuminate\Http\Request;

class AssessorController extends Controller
{
    // =============== DOSEN ===============
    public function index(Request $request)
    {
        $query = Assessor::dosen();
        
        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $dosen = $query->latest()->paginate(10)->withQueryString();
        return view('Admin.Assessment.Assessors.Dosen.index', compact('dosen'));
    }

    public function createDosen()
    {
        return view('Admin.Assessment.Assessors.Dosen.create');
    }

    public function storeDosen(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:assessors,email',
        ]);

        Assessor::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'role' => 'dosen'
        ]);

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan!');
    }

    public function editDosen($id)
    {
        $assessor = Assessor::findOrFail($id);
        
        if ($assessor->role !== 'dosen') {
            abort(404, 'Data bukan dosen');
        }
        
        return view('Admin.Assessment.Assessors.Dosen.edit', compact('assessor'));
    }

    public function updateDosen(Request $request, $id)
    {
        $assessor = Assessor::findOrFail($id);
        
        if ($assessor->role !== 'dosen') {
            abort(404, 'Data bukan dosen');
        }
        
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:assessors,email,' . $id . ',assessor_id',
        ]);

        $assessor->update($validated);
        
        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui!');
    }

    public function destroyDosen($id)
    {
        $assessor = Assessor::findOrFail($id);
        
        if ($assessor->role !== 'dosen') {
            abort(404, 'Data bukan dosen');
        }
        
        $assessor->delete();
        
        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus!');
    }

    // =============== MENTOR ===============
    public function mentorIndex(Request $request)
    {
        $query = Assessor::mentor();
        
        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $mentor = $query->latest()->paginate(10)->withQueryString();
        return view('Admin.Assessment.Assessors.Mentor.index', compact('mentor'));
    }

    public function createMentor()
    {
        return view('Admin.Assessment.Assessors.Mentor.create');
    }

    public function storeMentor(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:assessors,email',
        ]);

        Assessor::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'role' => 'mentor'
        ]);

        return redirect()->route('admin.mentor.index')
            ->with('success', 'Data mentor berhasil ditambahkan!');
    }

    public function editMentor($id)
    {
        $assessor = Assessor::findOrFail($id);
        
        if ($assessor->role !== 'mentor') {
            abort(404, 'Data bukan mentor');
        }
        
        return view('Admin.Assessment.Assessors.Mentor.edit', compact('assessor'));
    }

    public function updateMentor(Request $request, $id)
    {
        $assessor = Assessor::findOrFail($id);
        
        if ($assessor->role !== 'mentor') {
            abort(404, 'Data bukan mentor');
        }
        
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:assessors,email,' . $id . ',assessor_id',
        ]);

        $assessor->update($validated);
        
        return redirect()->route('admin.mentor.index')
            ->with('success', 'Data mentor berhasil diperbarui!');
    }

    public function destroyMentor($id)
    {
        $assessor = Assessor::findOrFail($id);
        
        if ($assessor->role !== 'mentor') {
            abort(404, 'Data bukan mentor');
        }
        
        $assessor->delete();
        
        return redirect()->route('admin.mentor.index')
            ->with('success', 'Data mentor berhasil dihapus!');
    }
}