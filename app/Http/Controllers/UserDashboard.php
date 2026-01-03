<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobVacancy;
use App\Models\MinibootcampEvent;
use App\Models\News;
use App\Models\JobApplication;

class UserDashboard extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexDashboard()
    {
        $events      = MiniBootcampEvent::latest()->take(5)->get();
        $vacancies   = JobVacancy::latest()->paginate(5);
        $news        = News::where('category', 'berita')->latest()->take(5)->get();
        $careerTips  = News::where('category', 'career_tips')->latest()->take(5)->get();
        $articles    = News::where('category', 'artikel')->latest()->take(5)->get();

        return view('User.Dashboard', compact('events', 'vacancies', 'news', 'careerTips', 'articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($job_id)
    {
          $job = JobVacancy::findOrFail($job_id);
        return view('User.Career.Apply.apply', compact('job'));
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request , $job_id)
{
    $request->validate([
        'cv'          => 'required|mimes:pdf,doc,docx|max:2048',
        'coverletter' => 'nullable|mimes:pdf,doc,docx|max:2048',
    ]);

    // cek apakah user sudah apply
    $existing = JobApplication::where('user_id', Auth::id())
        ->where('job_id', $job_id)
        ->first();

    if ($existing) {
        return redirect()
            ->back()
            ->with('error', '⚠️ Kamu sudah melamar pekerjaan ini sebelumnya.');
    }

    // Upload CV
    $cvPath = $request->file('cv')->store('cvs', 'public');

    // Upload cover letter (optional)
    $coverLetterPath = null;
    if ($request->hasFile('coverletter')) {
        $coverLetterPath = $request->file('coverletter')->store('coverletters', 'public');
    }

    dd([
            'all'        => $request->all(),
            'cv'         => $request->file('cv'),
            'coverletter'=> $request->file('coverletter'),
        ]);
    JobApplication::create([
        'user_id'          => Auth::id(),
        'job_id'           => $job_id,
        'cv_path'          => $cvPath,
        'coverletter_path' => $coverLetterPath,
        'status'           => 'applied',
        'applied_at'       => now(),
    ]);
    return redirect()
        ->route('user.career.index')
        ->with('success', '✅ Lamaran berhasil dikirim!');
}


    /**
     * Display the specified resource.
     */
    public function showEvents()
    {
        $events = MiniBootcampEvent::where('is_published', 1)->latest()->paginate(6);
        return view('User.Events.event', compact('events'));
    }
    public function eventDetails(string $id)
    {
        $event = MiniBootcampEvent::findOrFail($id);
        return view('User.Events.detail', compact('event'));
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