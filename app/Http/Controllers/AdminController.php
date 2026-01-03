<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventRegistration;
use App\Models\JobVacancy;
use App\Models\MinibootcampEvent;
use App\Models\User;
use App\Models\JobApplication;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $totalMahasiswa = User::where('role', 'mahasiswa')->where('is_active', true)->count();
    $totalAlumni = User::where('role', 'alumni')->where('is_active', true)->count();
    $lowonganAktif = JobVacancy::where('is_published', true)->count();
    $eventMendatang = MinibootcampEvent::where('tgl_mulai', '>', now())->count();

    // Chart pendaftar
    $jobs = JobVacancy::withCount('applications')->get();
    $labels = $jobs->pluck('judul'); 
    $applicants = $jobs->pluck('applications_count');

    // Aktivitas terbaru
    $logApplyJob = JobApplication::latest()->take(5)->with('user', 'job')->get()->map(fn($apply) => [
        'icon' => '👤',
        'message' => "{$apply->user->name} mendaftar lowongan: <b>{$apply->job->judul}</b>",
        'time' => $apply->created_at,
        'time_human' => $apply->created_at->diffForHumans()
    ]);

    $logEventRegister = EventRegistration::latest()->take(5)->with('user', 'event')->get()->map(fn($reg) => [
        'icon' => '🎟️',
        'message' => "{$reg->user->name} mendaftar event: <b>{$reg->event->judul}</b>",
        'time' => $reg->created_at,
        'time_human' => $reg->created_at->diffForHumans()
    ]);

    $logNewJob = JobVacancy::latest()->take(5)->get()->map(fn($job) => [
        'icon' => '📄',
        'message' => "Lowongan baru: <b>{$job->judul}</b>",
        'time' => $job->created_at,
        'time_human' => $job->created_at->diffForHumans()
    ]);

    $logNewEvent = MinibootcampEvent::latest()->take(5)->get()->map(fn($event) => [
        'icon' => '🎪',
        'message' => "Event baru ditambahkan: <b>{$event->judul}</b>",
        'time' => $event->created_at,
        'time_human' => $event->created_at->diffForHumans()
    ]);

    // Gabungkan semua log jadi satu, urutkan berdasarkan waktu terbaru
    $aktivitas = collect()
        ->merge($logApplyJob)
        ->merge($logEventRegister)
        ->merge($logNewJob)
        ->merge($logNewEvent)
        ->sortByDesc('time')
        ->take(10) // ambil 10 aktivitas terbaru
        ->values();

    // Lowongan terbaru
    $lowonganTerbaru = JobVacancy::latest()->take(5)->get();

    return view('Admin.Dashboard', compact(
        'totalMahasiswa',
        'totalAlumni',
        'lowonganAktif',
        'eventMendatang',
        'aktivitas',
        'labels', 
        'applicants',
        'lowonganTerbaru'
    ));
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