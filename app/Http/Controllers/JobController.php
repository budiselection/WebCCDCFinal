<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\JobVacancy;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Storage;
use App\Exports\JobApplicationsExport;
use Maatwebsite\Excel\Facades\Excel;

use Carbon\Carbon;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobVacancy::query();
        
        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }
        
        // Filter status
        if ($request->filled('status')) {
            $query->where('is_published', $request->status);
        }
        
        // Filter tipe
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        
        // Filter jurusan
        if ($request->filled('jurusan')) {
            $query->where('jurusan', 'like', "%{$request->jurusan}%");
        }
        
        $jobs = $query->withCount('applications')->latest()->paginate(15)->withQueryString();
        
        return view('Admin.Jobs.index', compact('jobs'));
    }

       public function dashboard()
    {
        $totalActiveVacancies = JobVacancy::where('is_published', true)->count();
        $totalDraftVacancies  = JobVacancy::where('is_published', false)->count();
        $totalApplicantsCount = JobApplication::count();
        $topVacancy = JobVacancy::withCount('applications')->orderByDesc('applications_count')->first();

        // Chart: top 10 lowongan by applicants
        $jobsForChart = JobVacancy::withCount('applications')
                        ->orderByDesc('applications_count')
                        ->take(10)
                        ->get();

        $chartLabels = $jobsForChart->pluck('judul');            // judul lowongan
        $chartData   = $jobsForChart->pluck('applications_count'); // jumlah pelamar

        // Aktivitas terbaru (gabungan apply + event registrasi + new job)
        $recentApplications = JobApplication::with(['user','job'])
                                ->latest()
                                ->take(5)
                                ->get()
                                ->map(fn($a) => [
                                    'icon' => '👤',
                                    'message' => "{$a->user->name} mendaftar lowongan: <b>{$a->job->judul}</b>",
                                    'time' => $a->created_at,
                                    'time_human' => $a->created_at->diffForHumans(),
                                ]);

        $recentJobs = JobVacancy::latest()->take(5)->get()->map(fn($j) => [
            'icon' => '📄',
            'message' => "Lowongan baru: <b>{$j->judul}</b>",
            'time' => $j->created_at,
            'time_human' => $j->created_at->diffForHumans(),
        ]);

        $activities = $recentApplications->merge($recentJobs)
                          ->sortByDesc('time')
                          ->values()
                          ->take(10);

        $latestJobs = JobVacancy::latest()->take(5)->get();

        return view('Admin.Jobs.dashboard', compact(
            'totalActiveVacancies',
            'totalDraftVacancies',
            'totalApplicantsCount',
            'topVacancy',
            'chartLabels',
            'chartData',
            'activities',
            'latestJobs'
        ));
    }
     public function create()
    {
        return view('Admin.Jobs.create');
    }
  public function store(Request $request)
{
    $validated = $request->validate([
        'judul'          => 'required|string|max:150',
        'deskripsi'      => 'nullable|string',
        'requirement'    => 'nullable|string',
        'foto_path'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'lokasi'         => 'nullable|string|max:100',
        'tipe'           => 'required|in:full-time,part-time,internship',
        'salary'         => 'nullable|integer',
        'jurusan'        => 'nullable|string|max:50',
        'tanggal_mulai'  => 'required|date',
        'tanggal_selesai'=> 'required|date|after_or_equal:tanggal_mulai',
        'company_name'   => 'required|string|max:100',
        'company_email'  => 'required|email|max:100',
        'company_phone'  => 'nullable|string|max:20',
        'is_published'   => 'required|in:draft,published,closed', // validasi tetap pake string
    ]);

    // Konversi status dari string ke integer
    $statusMap = [
        'draft' => 0,
        'published' => 1,
        'closed' => 2, // atau 0 juga? tergantung kebutuhan
    ];
    
    $validated['is_published'] = $statusMap[$request->is_published];

    if ($request->hasFile('foto_path')) {
        $validated['foto_path'] = $request->file('foto_path')->store('job_photos', 'public');
    }

    $validated['created_by'] = auth::id() ?? 1; // default 1 kalau belum ada auth

    JobVacancy::create($validated);

    return redirect()->route('admin.jobs.index')->with('success', 'Lowongan berhasil ditambahkan.');
}


    public function edit($id)
    {
        $job = JobVacancy::findOrFail($id);
        return view('Admin.Jobs.edit', compact('job'));
    }

    public function update(Request $request, $id)
{
    $job = JobVacancy::findOrFail($id);

    $validated = $request->validate([
        'judul'          => 'required|string|max:150',
        'deskripsi'      => 'nullable|string',
        'requirement'    => 'nullable|string',
        'lokasi'         => 'required|string|max:100',
        'tipe'           => 'required|in:full-time,part-time,internship,freelance',
        'tanggal_mulai'  => 'required|date',
        'tanggal_selesai'=> 'required|date|after_or_equal:tanggal_mulai',
        'salary'         => 'nullable|integer',
        'jurusan'        => 'nullable|string|max:50',
        'company_name'   => 'required|string|max:100',
        'company_email'  => 'nullable|email|max:100',
        'company_phone'  => 'nullable|string|max:20',
        'foto_path'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'is_published'   => 'required|in:draft,published,closed',
    ]);

    $statusMap = [
        'draft' => 0,
        'published' => 1,
        'closed' => 2, 
    ];
    
    $validated['is_published'] = $statusMap[$request->is_published];

    if ($request->hasFile('foto_path')) {
        // hapus foto lama
        if ($job->foto_path && Storage::disk('public')->exists($job->foto_path)) {
            Storage::disk('public')->delete($job->foto_path);
        }
        $validated['foto_path'] = $request->file('foto_path')->store('job_photos', 'public');
    }

    $job->update($validated);

    return redirect()->route('admin.jobs.index')->with('success', 'Lowongan berhasil diperbarui.');
}


    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
    {
        $job = JobVacancy::findOrFail($id);

    if ($job->foto_path && Storage::disk('public')->exists($job->foto_path)) {
        Storage::disk('public')->delete($job->foto_path);
    }

    $job->delete();

    return redirect()->route('admin.jobs.index')->with('success', 'Lowongan berhasil dihapus.');
    }
     // Daftar pelamar per lowongan
    public function applicants($jobId)
    {
    $job = JobVacancy::findOrFail($jobId);
        $applications = JobApplication::with('user')->where('job_id', $jobId)->paginate(20);

        return view('Admin.Jobs.applicants', compact('job','applications'));

    }
    public function exportApplicants($jobId)
    {
       $filename = 'applicants_job_'.$jobId.'_'.now()->format('Ymd_His').'.xlsx';
    return Excel::download(new JobApplicationsExport($jobId), $filename);
    }
}