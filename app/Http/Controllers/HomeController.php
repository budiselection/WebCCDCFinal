<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\JobVacancy;
use App\Models\JobApplication;
use App\Models\MinibootcampEvent;
use App\Models\News;
use App\Models\Achievement;
use App\Models\EventRegistration;
use App\Models\User;
use App\Models\Skill;
use App\Models\Banner;
use App\Models\ProjectLike;


use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Reader\Xls\RC4;

class HomeController extends Controller
{

    public function index()
    {
        $events      = MiniBootcampEvent::latest()->take(5)->get();
        $vacancies   = JobVacancy::latest()->paginate(5);
        $news        = News::where('category', 'berita')->latest()->take(5)->get();
        $careerTips  = News::where('category', 'career_tips')->latest()->take(5)->get();
        $articles    = News::where('category', 'artikel')->latest()->take(5)->get();
        $partners = Banner::partner()
                  ->active()
                  ->orderBy('banner_id')
                  ->get(['title', 'image_path', 'link_url']);
    
        $banners = Banner::typeBanner()
                    ->active()
                    ->latest()
                    ->take(5)
                    ->get();

        return view('landing', compact('events','banners', 'vacancies','partners', 'news', 'careerTips', 'articles'));
    }
     public function indexDashboard()
    {
        
        $events      = MiniBootcampEvent::latest()->take(5)->get();
        $vacancies   = JobVacancy::latest()->paginate(5);
        $news        = News::where('category', 'berita')->latest()->take(5)->get();
        $careerTips  = News::where('category', 'career_tips')->latest()->take(5)->get();
        $articles    = News::where('category', 'artikel')->latest()->take(5)->get();
        $partners = Banner::partner()->active()->orderBy('banner_id')->get(['title', 'image_path', 'link_url']);
    $banners     = Banner::typeBanner()
                        ->active()
                        ->latest()
                        ->get();  
        return view('landing', compact('events','banners', 'vacancies','partners', 'news', 'careerTips', 'articles'));
    }
    public function newsIndex(Request $request){
        $query = News::published() ->whereIn('category', ['berita', 'artikel']); // Hanya yang published
        
        // Filter berdasarkan kategori
        $query->byCategory($request->category);
        
        // Filter berdasarkan tahun
        if ($request->has('year') && $request->year != 'Semua Tahun') {
            $query->whereYear('created_at', $request->year);
        }
        
        // Search berdasarkan judul atau konten
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        $contents = $query->latest()->paginate(9);
        
        return view('User.Berita.indexBerita', compact('contents'));
    }

    public function Newsdetails($slug)
    {
       $berita = News::published()->where('slug', $slug)->firstOrFail();
    
    // Rekomendasi konten terkait
    $relatedNews = News::published()
                      ->where('category', $berita->category)
                      ->where('slug', '!=', $slug)
                      ->whereNotNull('slug')
                      ->latest()
                      ->take(3)
                      ->get();
    
    return view('User.Berita.detail', compact('berita', 'relatedNews'));;
    }
    public function Article(){
         $articles   = News::where('category', 'artikel')->latest()->paginate(6, ['*'], 'article_page');
        return view('User.Artikel.artikel', compact('articles'));
    }
    public function ArticleDetails($news_id){
          $articles = News::where('news_id', $news_id)->latest()->firstOrFail();
        return view('User.Artikel.artikel-detail', compact('articles'));
    }
    /**
     * Menampilkan daftar career tips
     */
    public function CareerTips()
    {
        $career_tips = News::where('category', 'career_tips')
            ->where('is_published', true) // Hanya yang dipublikasikan
            ->latest()
            ->paginate(6, ['*'], 'tips_page');
        
        return view('User.CareerTips.CareerTips', compact('career_tips'));
    }

    /**
     * Menampilkan detail career tips
     */
    public function CareerTipsDetails($news_id)
    {
        $career_tips = News::where('news_id', $news_id)
            ->where('category', 'career_tips')
            ->where('is_published', true) // Hanya yang dipublikasikan
            ->firstOrFail();

        // Ambil career tips terkait (kecuali yang sedang dibaca)
        $relatedTips = News::where('category', 'career_tips')
            ->where('is_published', true)
            ->where('news_id', '!=', $news_id)
            ->latest()
            ->take(3)
            ->get();

        // Hitung estimasi waktu baca
        $wordCount = str_word_count(strip_tags($career_tips->content));
        $readTime = ceil($wordCount / 200);

        return view('User.CareerTips.CareerTips-detail', compact('career_tips', 'relatedTips', 'readTime'));
    }

    public function Career(){
        session(['last_list' => request()->fullUrl()]);
        $career    = JobVacancy::where('is_published', 1)->latest()->paginate(6, ['*'], 'tips_page');
        return view('User.Career.karir', compact('career'));
    }
    public function CareerDetails($job_id){
        session(['last_detail' => request()->fullUrl()]); // simpan URL detail
          $job = JobVacancy::where('job_id', $job_id)->latest()->firstOrFail();
        return view('User.Career.detail', compact('job'));
    }
    public function createJobApplication($job_id)
    {
          $job = JobVacancy::findOrFail($job_id);
        return view('User.Career.Apply.apply', compact('job'));
    }
     public function jobApplication(Request $request , $job_id)
    {
         $request->validate([
        'cv'          => 'required|mimes:pdf,doc,docx|max:6144',
        'coverletter' => 'nullable|mimes:pdf,doc,docx|max:6144',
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
    JobApplication::create([
        'user_id'          => Auth::id(),
        'job_id'           => $job_id,
        'cv_path'          => $cvPath,
        'coverletter_path' => $coverLetterPath,
        'status'           => 'applied',
        'applied_at'       => now(),
    ]);
    return redirect(session('last_detail', route('user.career.index',$job_id))) 
        ->with('success', 'Lamaran berhasil dikirim.'); 
        
    }

    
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
    public function eventRegistration($eventId){
        try {
        DB::transaction(function () use ($eventId) {
            // Lock event row
            $event = MinibootcampEvent::where('event_id', $eventId)
                        ->lockForUpdate()
                        ->firstOrFail();

            // Cek kalau user sudah daftar
            $exists = EventRegistration::where('user_id', Auth::id())
                ->where('event_id', $eventId)
                ->exists();

            if ($exists) {
                throw new \Exception('Anda sudah terdaftar di event ini.');
            }

            // Hitung jumlah peserta yang sudah daftar
            $currentCount = EventRegistration::where('event_id', $eventId)
                ->where('status', 'registered')
                ->count();

            if ($currentCount >= $event->kuota) {
                throw new \Exception('Kuota event sudah penuh.');
            }

            // Simpan pendaftaran
            EventRegistration::create([
                'user_id'  => Auth::id(),
                'event_id' => $eventId,
                'status'   => 'registered',
            ]);
        });

        return redirect()->route('user.events.show', $eventId)
            ->with('success', 'Berhasil mendaftar event!');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }}
    public function showProfile(){
        $user = Auth::user();
        return view('User.Profile.edit', compact('user'));
    }

   public function update(Request $request)
{
    $user = Auth::user();

    // Validasi data kecuali file
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:100|unique:users,email,' . $user->user_id . ',user_id',
        'username' => 'required|string|max:30|unique:users,username,' . $user->user_id . ',user_id',
        'no_hp' => 'nullable|string|max:15',
        'gender' => 'nullable|in:L,P',
        'alamat' => 'nullable|string',
        'jurusan' => 'nullable|string|max:50',
        'graduation_year' => 'nullable|digits:4',
        'hard_skills' => 'nullable|array',
        'hard_skills.*' => 'string|max:50',
        'soft_skills' => 'nullable|array',
        'soft_skills.*' => 'string|max:50',
        'profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // nullable biar tidak wajib
    ]);

    // Update data user (tanpa file)
    $user->update([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'username' => $validated['username'],
        'no_hp' => $validated['no_hp'] ?? null,
        'gender' => $validated['gender'] ?? null,
        'alamat' => $validated['alamat'] ?? null,
        'jurusan' => $validated['jurusan'] ?? null,
        'graduation_year' => $validated['graduation_year'] ?? null,
    ]);

    // Handle upload foto profil jika ada
    if ($request->hasFile('profil')) {
        // Hapus foto lama jika ada
        if ($user->profile) {
            Storage::disk('public')->delete($user->profile);
        }
        
        // Simpan foto baru
        $path = $request->file('profil')->store('profile-photos', 'public');
        $user->profile = $path;
        $user->save();
    }

    // Ambil data dari form
    $hardSkills = $request->input('hard_skills', []);
    $softSkills = $request->input('soft_skills', []);
    $deletedHard = $request->input('deleted_hard_skills', []);
    $deletedSoft = $request->input('deleted_soft_skills', []);

    // Hapus relasi user-skill
    if (!empty($deletedHard)) {
        $user->skills()->detach($deletedHard);

        // Hapus skill dari tabel 'skills' jika tidak dipakai user lain
        Skill::whereIn('skill_id', $deletedHard)
            ->whereDoesntHave('users')
            ->delete();
    }

    if (!empty($deletedSoft)) {
        $user->skills()->detach($deletedSoft);

        // Hapus skill dari tabel 'skills' jika tidak dipakai user lain
        Skill::whereIn('skill_id', $deletedSoft)
            ->whereDoesntHave('users')
            ->delete();
    }

    // Simpan hard skill baru
    foreach ($hardSkills as $name) {
        $skill = Skill::firstOrCreate(['name' => $name, 'type' => 'hard']);
        $user->skills()->syncWithoutDetaching([$skill->skill_id]);
    }

    // Simpan soft skill baru
    foreach ($softSkills as $name) {
        $skill = Skill::firstOrCreate(['name' => $name, 'type' => 'soft']);
        $user->skills()->syncWithoutDetaching([$skill->skill_id]);
    }
    
    return redirect()->route('user.profile.edit')
                 ->with('success', 'Profil berhasil diperbarui!');
}
    public function Achievements()
    {
        $achievements = Achievement::where('user_id', Auth::id())->latest()->get();
        return view('User.Achievement.index', compact('achievements'));
    }

    public function createachievements()
    {
        return view('User.Achievement.create');
    }

    public function storeachievements(Request $request)
    {
        $request->validate([
            'semester' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|url|max:500',  
        ]);

        Achievement::create([
            'user_id' => Auth::id(),
            'semester' => $request->semester,
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
        ]);

        return redirect()->route('user.achievements.index')->with('success', 'Capaian berhasil ditambahkan!');
    }
    // Form edit capaian
    public function editachievements($id)
    {
        $achievement = Achievement::where('user_id', Auth::id())->findOrFail($id);
        return view('User.Achievement.edit', compact('achievement'));
    }

    // Update capaian
    public function updateachievements(Request $request, $id)
    {
        $request->validate([
           'semester' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link' => 'nullable|url|max:500',  
        ]);

        $achievement = Achievement::where('user_id', Auth::id())->findOrFail($id);

        $achievement->update([
            'semester'     => $request->semester,
            'title'     => $request->title,
            'description' => $request->description,
            'link'=> $request->link,
        ]);

        return redirect()->route('user.achievements.index')->with('success', 'Capaian berhasil diperbarui.');
    }

    // Hapus capaian
    public function destroyachievements($id)
    {
        $achievement = Achievement::where('user_id', Auth::id())->findOrFail($id);
        $achievement->delete();

        return redirect()->route('user.achievements.index')->with('success', 'Capaian berhasil dihapus.');
    }
    public function indextallent(Request $request)
{
    $query = User::with(['skills', 'achievements' => function($q) {
        $q->withCount('likes');
    }]);

    // Search dengan pengecekan kolom yang ada
    if ($request->search) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', "%{$request->search}%");
            
            // Cek apakah kolom jurusan ada
            if (Schema::hasColumn('users', 'jurusan')) {
                $q->orWhere('jurusan', 'like', "%{$request->search}%");
            }
            
            // Cek apakah kolom email ada (opsional)
            if (Schema::hasColumn('users', 'email')) {
                $q->orWhere('email', 'like', "%{$request->search}%");
            }
        });
    }

    // Filter
    if ($request->filter === 'popular') {
        $query->whereHas('achievements', function($q) {
            $q->has('likes', '>', 0);
        })->latest('user_id');
        
    } elseif ($request->filter === 'projects') {
        $query->withCount('achievements')
              ->orderBy('achievements_count', 'desc');
    } else {
        $query->latest('user_id');
    }

    $talents = $query->paginate(12);

    if ($request->ajax()) {
        return view('User.Achievement.talents-list', ['talents' => $talents])->render();
    }

    return view('User.Achievement.talents', compact('talents'));
}
public function like($id)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'Please login first'
        ], 401);
    }

    $achievement = Achievement::findOrFail($id);

    $like = ProjectLike::firstOrCreate([
        'user_id' => Auth::id(),
        'achievement_id' => $achievement->id
    ]);

    // Refresh untuk get data terbaru
    $achievement->refresh();
    $achievement->loadCount('likes');

    return response()->json([
        'success' => true,
        'likes_count' => $achievement->likes_count,
        'is_liked' => true
    ]);
}

public function unlike($id)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'Please login first'
        ], 401);
    }

    $achievement = Achievement::findOrFail($id);

    ProjectLike::where([
        'user_id' => Auth::id(),
        'achievement_id' => $achievement->id
    ])->delete();

    // Refresh untuk get data terbaru
    $achievement->refresh();
    $achievement->loadCount('likes');

    return response()->json([
        'success' => true,
        'likes_count' => $achievement->likes_count,
        'is_liked' => false
    ]);
}
public function toggleLike($id)
{
    if (!Auth::check()) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }

    $achievement = Achievement::findOrFail($id);
    $userId = Auth::id();

    $existing = $achievement->likes()->where('user_id', $userId)->first();

    if ($existing) {
        $existing->delete();
        $isLiked = false;
    } else {
        $achievement->likes()->create(['user_id' => $userId]);
        $isLiked = true;
    }

    $achievement->loadCount('likes');

    return response()->json([
        'success' => true,
        'likes_count' => $achievement->likes_count,
        'is_liked' => $isLiked
    ]);
}
 /**
     * Tampilkan halaman dashboard user
     */
    public function indexUserDashboard()
    {
        $user = Auth::user();
        
        // Ambil semua lamaran pekerjaan user
        $jobApplications = JobApplication::with('job')
            ->where('user_id', $user->user_id)  // user_id sebagai primary key di tabel users
            ->orderBy('created_at', 'DESC')
            ->get();
        
        // Ambil semua pendaftaran event user
        $eventRegistrations = EventRegistration::with('event')
            ->where('user_id', $user->user_id)  // user_id sebagai primary key
            ->orderBy('created_at', 'DESC')
            ->get();
        
        return view('User.Dashboard', compact('jobApplications', 'eventRegistrations'));
    }
    
    /**
     * Cancel lamaran pekerjaan
     */
    public function cancelJobApplication($id)
    {
        $application = JobApplication::where('user_id', Auth::user()->user_id)
            ->where('application_id', $id)
            ->firstOrFail();
        
        // Hapus lamaran (karena tidak ada kolom status di model)
        $application->delete();
        
        return redirect()->back()->with('success', 'Lamaran pekerjaan berhasil dibatalkan');
    }
    
    /**
     * Cancel pendaftaran event
     */
    public function cancelEventRegistration($id)
    {
        $registration = EventRegistration::where('user_id', Auth::user()->user_id)
            ->where('reg_id', $id)
            ->firstOrFail();
        
        // Update status menjadi 'cancelled' (sesuai dengan kolom status di tabel)
        $registration->update([
            'status' => 'cancelled'
        ]);
        
        return redirect()->back()->with('success', 'Pendaftaran event berhasil dibatalkan');
    }

}