<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Http\Requests\StoreJobVacancyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class AdminJobVacancyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = JobVacancy::with('admin')->latest()->paginate(10);
        return view('Admin.Job.index', compact('jobs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.Job.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $path = $request->file('foto_path')?->store('jobs', 'public');

        JobVacancy::create([
            ...$request->validated(),
            'foto_path'  => $path,
            'created_by' => Auth::guard('admin')->id(),
        ]);

        return redirect()->route('Admin.Jobs.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         return view('admin.job.show', compact('job'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JobVacancy $job)
    {
        return view('admin.job.edit', compact('job'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreJobVacancyRequest $request, JobVacancy $job)
    {
        // $path = $job->foto_path;
        // if ($request->hasFile('foto_path')) {
        //     $path = $request->file('foto_path')->store('jobs', 'public');
        // }

        // $job->update([
        //     ...$request->validated(),
        //     'foto_path' => $path,
        // ]);

        // return redirect()->route('admin.jobs.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobVacancy $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Lowongan berhasil dihapus.');
    }
}