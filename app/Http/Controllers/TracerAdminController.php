<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TracerQuestion;
use App\Models\TracerQuestionAnswer;
use App\Models\TracerSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TracerAdminController extends Controller
{
    /**
     * Dashboard Tracer Study
     */
    public function index()
{
    $totalAlumni = User::where('role', 'alumni')->count();
    
    // Hitung alumni yang sudah mengisi tracer
    $alumniFilled = TracerQuestionAnswer::distinct('user_id')->count('user_id');
    
    // Persentase
    $percentage = $totalAlumni > 0 ? round(($alumniFilled / $totalAlumni) * 100, 2) : 0;
    
    // Statistik per section
    $sectionStats = [];
    $sections = ['A','B','C1','C2','C3','C4','D','E','F','G'];
    
    foreach ($sections as $section) {
        $sectionStats[$section] = TracerQuestionAnswer::where('section', $section)
            ->distinct('user_id')
            ->count('user_id');
    }
    
    // Data pengisian per bulan (6 bulan terakhir)
    $monthlyData = TracerQuestionAnswer::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(DISTINCT user_id) as total')
        )
        ->where('created_at', '>=', Carbon::now()->subMonths(6))
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy('month', 'asc')
        ->get();
    
    $chartLabels = [];
    $chartData = [];
    
    foreach ($monthlyData as $data) {
        $chartLabels[] = Carbon::create($data->year, $data->month, 1)->format('M Y');
        $chartData[] = $data->total;
    }
    
    // Ambil data setting
    $setting = TracerSetting::first();
    
    return view('Admin.Tracer.index', compact(
        'totalAlumni', 
        'alumniFilled', 
        'percentage', 
        'sectionStats',
        'chartLabels',
        'chartData',
        'setting'
    ));
}
    
    /**
     * Daftar alumni yang sudah mengisi tracer
     */
    public function alumniList(Request $request)
    {
         $query = User::where('role', 'alumni')
        ->withCount(['tracerAnswers as sections_filled' => function($q) {
            $q->select(DB::raw('COUNT(DISTINCT section)'));
        }])
        ->with(['tracerAnswers' => function($q) {
            $q->latest()->take(1);
        }]);
    
    // Filter berdasarkan status pengisian
    if ($request->has('filled') && $request->filled != '') {
        if ($request->filled == 'yes') {
            $query->has('tracerAnswers', '>', 0);
        } elseif ($request->filled == 'no') {
            $query->doesntHave('tracerAnswers');
        }
    }
    
    // ✅ PERBAIKAN: Filter berdasarkan graduation_year
    if ($request->has('angkatan') && $request->angkatan != '') {
        $query->where('graduation_year', $request->angkatan);
    }
    
    $alumni = $query->orderBy('name')->paginate(15);
    
    // ✅ PERBAIKAN: Ambil daftar graduation_year untuk filter
    $angkatans = User::where('role', 'alumni')
        ->whereNotNull('graduation_year')
        ->distinct()
        ->orderBy('graduation_year', 'desc')
        ->pluck('graduation_year');
    
    return view('Admin.Tracer.alumni', compact('alumni', 'angkatans'));
    }
    
    /**
     * Detail jawaban tracer seorang alumni
     */
    public function alumniDetail($userId)
    {
        $user = User::with(['tracerAnswers.question'])->findOrFail($userId);
    
    // Kelompokkan jawaban per section
    $answersBySection = $user->tracerAnswers
        ->groupBy('section')
        ->sortKeys();
    
    return view('Admin.Tracer.alumni_detail', compact('user', 'answersBySection'));;
    }
    
    /**
     * Export data alumni ke Excel
     */
    public function export()
    {
        // Bisa diimplementasikan dengan Laravel Excel
        // Sementara redirect back
        return redirect()->back()->with('info', 'Fitur export sedang dalam pengembangan');
    }
    
    /**
     * Kelola pertanyaan tracer
     */
    public function questionsIndex(Request $request)
    {
        $sections = ['A','B','C1','C2','C3','C4','D','E','F','G'];
        
        $currentSection = $request->get('section', 'A');
        
        $questions = TracerQuestion::where('section', $currentSection)
            ->orderBy('code')
            ->paginate(20);
        
        return view('Admin.Tracer.questions', compact('questions', 'sections', 'currentSection'));
    }
    
    /**
     * Form tambah pertanyaan
     */
    public function questionsCreate()
    {
        $sections = ['A','B','C1','C2','C3','C4','D','E','F','G'];
        $nextCode = $this->generateNextCode(request('section', 'A'));
        
        return view('Admin.Tracer.questions_form', [
            'sections' => $sections,
            'nextCode' => $nextCode,
            'section' => request('section', 'A')
        ]);
    }
    
    /**
     * Simpan pertanyaan baru
     */
    public function questionsStore(Request $request)
    {
        $request->validate([
            'section' => 'required|in:A,B,C1,C2,C3,C4,D,E,F,G',
            'code' => 'required|string|max:10|unique:tracer_questions,code',
            'question' => 'required|string',
            'is_required' => 'boolean'
        ]);
        
        TracerQuestion::create([
            'section' => $request->section,
            'code' => $request->code,
            'question' => $request->question,
            'is_required' => $request->boolean('is_required')
        ]);
        
        return redirect()->route('admin.tracer.questions', ['section' => $request->section])
            ->with('success', 'Pertanyaan berhasil ditambahkan');
    }
    
    /**
     * Form edit pertanyaan
     */
    public function questionsEdit($id)
    {
        $question = TracerQuestion::findOrFail($id);
        $sections = ['A','B','C1','C2','C3','C4','D','E','F','G'];
        
        return view('Admin.Tracer.questions_form', compact('question', 'sections'));
    }
    
    /**
     * Update pertanyaan
     */
    public function questionsUpdate(Request $request, $id)
    {
        $question = TracerQuestion::findOrFail($id);
        
        $request->validate([
            'section' => 'required|in:A,B,C1,C2,C3,C4,D,E,F,G',
            'code' => 'required|string|max:10|unique:tracer_questions,code,' . $id . ',question_id',
            'question' => 'required|string',
            'is_required' => 'boolean'
        ]);
        
        $question->update([
            'section' => $request->section,
            'code' => $request->code,
            'question' => $request->question,
            'is_required' => $request->boolean('is_required')
        ]);
        
        return redirect()->route('admin.tracer.questions', ['section' => $question->section])
            ->with('success', 'Pertanyaan berhasil diperbarui');
    }
    
    /**
     * Hapus pertanyaan
     */
    public function questionsDestroy($id)
    {
        $question = TracerQuestion::findOrFail($id);
        
        // Cek apakah sudah ada jawaban
        if ($question->answers()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus pertanyaan yang sudah memiliki jawaban');
        }
        
        $section = $question->section;
        $question->delete();
        
        return redirect()->route('admin.tracer.questions', ['section' => $section])
            ->with('success', 'Pertanyaan berhasil dihapus');
    }
    
    /**
     * Generate kode pertanyaan berikutnya
     */
    private function generateNextCode($section)
    {
        $lastQuestion = TracerQuestion::where('section', $section)
            ->orderBy('code', 'desc')
            ->first();
        
        if (!$lastQuestion) {
            return $section . '1';
        }
        
        $lastCode = $lastQuestion->code;
        $number = intval(preg_replace('/[^0-9]/', '', $lastCode)) + 1;
        
        return $section . $number;
    }
    
    /**
     * Pengaturan periode tracer
     */
    public function settings()
    {
        $setting = TracerSetting::firstOrCreate(['id' => 1]);
        return view('Admin.Tracer.settings', compact('setting'));
    }
    
    /**
     * Update pengaturan periode
     */
    public function settingsUpdate(Request $request)
    {
        $request->validate([
            'open_at' => 'required|date',
            'close_at' => 'required|date|after:open_at',
            'is_open' => 'boolean'
        ]);
        
        TracerSetting::updateOrCreate(['id' => 1], [
            'open_at' => $request->open_at,
            'close_at' => $request->close_at,
            'is_open' => $request->boolean('is_open')
        ]);
        
        return redirect()->back()->with('success', 'Pengaturan periode tracer berhasil diperbarui');
    }
    
    /**
     * Statistik lengkap tracer
     */
    public function statistics()
    {
        $totalAlumni = User::where('role', 'alumni')->count();
        $alumniFilled = TracerQuestionAnswer::distinct('user_id')->count('user_id');
        
        // Statistik per jawaban di section B
        $sectionBStats = TracerQuestionAnswer::where('section', 'B')
            ->select('answer_text', DB::raw('COUNT(DISTINCT user_id) as total'))
            ->groupBy('answer_text')
            ->get();
        
        // Statistik per tahun lulus
        $yearlyStats = User::where('role', 'alumni')
            ->select('angkatan', DB::raw('COUNT(*) as total_alumni'))
            ->withCount(['tracerAnswers as filled_count' => function($q) {
                $q->select(DB::raw('COUNT(DISTINCT user_id)'));
            }])
            ->groupBy('angkatan')
            ->orderBy('angkatan', 'desc')
            ->get();
        
        return view('Admin.Tracer.statistics', compact(
            'totalAlumni', 
            'alumniFilled', 
            'sectionBStats', 
            'yearlyStats'
        ));
    }
}