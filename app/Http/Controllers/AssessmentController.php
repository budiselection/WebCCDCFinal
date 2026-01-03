<?php

namespace App\Http\Controllers;


use App\Models\Assessment;
use App\Models\Question;;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AssessmentResultController;

class AssessmentController extends Controller
{
    /**
     * Show form untuk mahasiswa buat assessment baru
     */
    public function create()
{
    // 🎯 CEK 1: Assessment yang belum completed
    $existingAssessment = Assessment::where('user_id', Auth::id())
        ->where('status', '!=', 'completed')
        ->where('is_retry', false) // Hanya assessment original
        ->first();

    if ($existingAssessment) {
        return redirect()->route('user.assessment.success', $existingAssessment)
            ->with('info', 'Anda sudah memiliki assessment yang sedang berjalan.');
    }

    // 🎯 CEK 2: Limit assessment creation (maksimal 2: 1 magang + 1 tidak magang)
    $userAssessments = Assessment::where('user_id', Auth::id())
        ->where('is_retry', false) // Hitung assessment original saja
        ->get();

    $assessmentCount = [
        'magang' => $userAssessments->where('status_magang', 'magang')->count(),
        'tidak_magang' => $userAssessments->where('status_magang', 'tidak')->count()
    ];

    // Jika sudah mencapai batas maksimal
    if ($assessmentCount['magang'] >= 1 && $assessmentCount['tidak_magang'] >= 1) {
        return redirect()->route('user.assessment.index')
            ->with('error', 'Anda sudah mencapai batas maksimal assessment (1x magang + 1x tidak magang).');
    }

    return view('User.Assessment.create', compact('assessmentCount'));
}

    /**
     * Store assessment baru dari mahasiswa
     */
    public function store(Request $request)
    {
        $request->validate([
            'status_magang' => 'required|in:magang,tidak',
        ]);

        // Buat assessment baru
        $assessment = Assessment::create([
            'user_id' => Auth::id(),
            'status_magang' => $request->status_magang,
            'status' => 'draft', // Akan diubah ke 'in_review' setelah admin assign penilai
        ]);

        return redirect()->route('user.assessment.success', $assessment)
            ->with('success', 'Assessment berhasil dibuat! Admin akan menugaskan penilai.');
    }

    /**
     * Show success page setelah mahasiswa buat assessment
     */
    public function success(Assessment $assessment)
    {
        // Pastikan assessment milik user yang login
        if ($assessment->user_id !== Auth::id()) {
            abort(403);
        }

        return view('User.Assessment.success', compact('assessment'));
    }

    /**
     * Show list assessments milik mahasiswa (history)
     */
    public function index()
    {
         $assessments = Assessment::where('user_id', Auth::id())
        ->with(['assessmentAssessors.assessor'])
        ->latest()
        ->paginate(10);

    // 🎯 LOAD TOKENS UNTUK ASSESSMENT YANG MASIH DRAFT
    $assessments->each(function ($assessment) {
        if ($assessment->status == 'draft') {
            // Cari token untuk penilai 'diri_sendiri' atau penilai pertama
            $selfAssessor = $assessment->assessmentAssessors
                ->where('assessor.role', 'diri_sendiri')
                ->first();
            
            if ($selfAssessor) {
                $assessment->self_token = $selfAssessor->token;
            } else {
                // Fallback ke token pertama jika tidak ada diri_sendiri
                $assessment->self_token = $assessment->assessmentAssessors->first()->token ?? null;
            }
        }
    });

    return view('User.Assessment.index', compact('assessments'));
    }

    /**
     * Show detail assessment milik mahasiswa
     */
   public function show(Assessment $assessment)
{
    if ($assessment->user_id !== Auth::id()) {
        abort(403);
    }

    $assessment->load([
        'assessmentAssessors.assessor', 
        'answers.question',
        'answers.assessmentAssessor.assessor'
    ]);

    // 🎯 PERBAIKI: Panggil controller yang benar
    $questions = Question::where('is_active', true)->orderBy('question_id')->get();
    $competencyResults = app(AssessmentResultController::class)
                        ->calculateCompetencyLevels($assessment, $questions);

    return view('User.Assessment.show', compact('assessment', 'competencyResults'));
}
    // Tambah method ini di AssessmentController.php

/**
 * Handle pengajuan retry request dari mahasiswa
 */
public function storeRetryRequest(Request $request, Assessment $assessment)
{
    // Validasi ownership
    if ($assessment->user_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    // Validasi business rules
    if (!$assessment->canRequestRetry()) {
        return redirect()->route('user.assessment.show', $assessment)
            ->with('error', 'Anda tidak memenuhi syarat untuk mengajukan pengulangan.');
    }

    $request->validate([
        'retry_reason' => 'nullable|string|max:500',
    ]);

    try {
        // Buat assessment baru untuk retry
        $newAssessment = Assessment::create([
            'user_id' => $assessment->user_id,
            'status_magang' => $assessment->status_magang,
            'status' => 'draft',
            'parent_assessment_id' => $assessment->assessment_id,
            'is_retry' => true,
            'retry_reason' => $request->retry_reason,
            'retry_status' => 'pending',
        ]);

        // Update assessment original dengan retry status
        $assessment->update([
            'retry_status' => 'pending',
            'retry_reason' => $request->retry_reason,
        ]);

        return redirect()->route('user.assessment.show', $assessment)
            ->with('success', 'Permintaan pengulangan berhasil diajukan! Menunggu persetujuan admin.');

    } catch (\Exception $e) {
        Log::error('Retry request failed: ' . $e->getMessage());
        return redirect()->route('user.assessment.show', $assessment)
            ->with('error', 'Gagal mengajukan pengulangan. Silakan coba lagi.');
    }
}

/**
 * Show form untuk assessment retry (jika approved)
 */
public function showRetryAssessment(Assessment $assessment)
{
    // Validasi
    if ($assessment->user_id !== Auth::id()) {
        abort(403);
    }

    if (!$assessment->isRetryApproved()) {
        return redirect()->route('user.assessment.show', $assessment->parentAssessment)
            ->with('error', 'Assessment pengulangan belum disetujui.');
    }

    return view('User.Assessment.retry-button', compact('assessment'));
}

   public function exportPdf(Assessment $assessment)
{
    if ($assessment->user_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    $assessment->load([
        'user',
        'assessmentAssessors.assessor',
        'answers.assessmentAssessor.assessor',
        'answers.question'
    ]);

    $questions = Question::where('is_active', true)->orderBy('question_id')->get();
    $competencyResults = (new AssessmentResultController())->calculateCompetencyLevels($assessment, $questions);
    
    $totalLevel3 = collect($competencyResults)->where('achieved_level', 3)->count();
    $totalCompetencies = count($competencyResults);
    $percentage = $totalCompetencies > 0 ? round(($totalLevel3 / $totalCompetencies) * 100, 2) : 0;

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('User.Assessment.pdf', [
        'assessment' => $assessment,
        'competencyResults' => $competencyResults,
        'totalLevel3' => $totalLevel3,
        'totalCompetencies' => $totalCompetencies,
        'percentage' => $percentage,
    ]);

    // Set PDF options
    $pdf->setPaper('A4', 'portrait');
    $pdf->setOptions([
        'defaultFont' => 'sans-serif',
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled' => true,
    ]);

    // Download PDF
    return $pdf->download("assessment-result-{$assessment->assessment_id}.pdf");
}
}