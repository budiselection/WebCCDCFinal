<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assessment;
use App\Models\Assessor;
use App\Models\AssessmentAssessor;
use Illuminate\Support\Str;
use App\Mail\AssessmentInvitation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminAssessmentController extends Controller
{
     /**
     * List semua assessments untuk admin
     */
    public function index(Request $request)
    {
        $query = Assessment::with(['user', 'assessmentAssessors.assessor']);
        
        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('title', 'like', "%{$search}%");
            });
        }
        
        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter tipe
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        
        $assessments = $query->latest()->paginate(10)->withQueryString();

        return view('Admin.Assessment.index', compact('assessments'));
    }

    /**
     * Show detail assessment untuk admin
     */
    public function show(Assessment $assessment)
    {
        $assessment->load(['user', 'assessmentAssessors.assessor', 'answers.question']);
        
        // Get available assessors berdasarkan role
        $availableDosens = Assessor::where('role', 'dosen')->get();
        $availableMentors = Assessor::where('role', 'mentor')->get();

        return view('Admin.Assessment.show', compact(
            'assessment', 
            'availableDosens', 
            'availableMentors'
        ));
    }

    /**
     * Assign penilai ke assessment
     */
//     public function assignAssessors(Request $request, Assessment $assessment)
// {
//     $request->validate([
//         'dosen_id' => 'required|exists:assessors,assessor_id',
//         'mentor_id' => $assessment->isMagang() ? 'required|exists:assessors,assessor_id' : 'nullable',
//     ]);

//     // Hapus penilai lama jika ada
//     $assessment->assessmentAssessors()->delete();

//     // 1. Assign Dosen Pembimbing - FIX: gunakan assessment_id
//     $dosen = Assessor::find($request->dosen_id);
//     $dosenToken = Str::uuid();
    
//     AssessmentAssessor::create([
//         'assessment_id' => $assessment->assessment_id, // ✅ BENAR
//         'assessor_id' => $dosen->assessor_id,
//         'token' => $dosenToken,
//     ]);

//     // 2. Assign Mentor (jika magang) - FIX: gunakan assessment_id
//     if ($assessment->isMagang() && $request->mentor_id) {
//         $mentor = Assessor::find($request->mentor_id);
//         $mentorToken = Str::uuid();
        
//         AssessmentAssessor::create([
//             'assessment_id' => $assessment->assessment_id, // ✅ BENAR
//             'assessor_id' => $mentor->assessor_id,
//             'token' => $mentorToken,
//         ]);
//     }

//     // 3. Assign Diri Sendiri (otomatis) - FIX: gunakan assessment_id
//     $diriToken = Str::uuid();
//     $diriSendiri = Assessor::create([
//         'nama' => $assessment->user->name,
//         'role' => 'diri_sendiri',
//         'email' => $assessment->user->email,
//     ]);

//     AssessmentAssessor::create([
//         'assessment_id' => $assessment->assessment_id, // ✅ BENAR
//         'assessor_id' => $diriSendiri->assessor_id,
//         'token' => $diriToken,
//     ]);

//     // Update status assessment
//     $assessment->update(['status' => 'in_review']);

//     return redirect()->route('admin.assessments.show', $assessment)
//         ->with('success', 'Penilai berhasil ditugaskan! Link telah dikirim.');
// }


        public function assignAssessors(Request $request, Assessment $assessment)
{
    set_time_limit(60);
    $request->validate([
        'dosen_id' => 'required|exists:assessors,assessor_id',
        'mentor_id' => $assessment->isMagang() ? 'required|exists:assessors,assessor_id' : 'nullable',
    ]);

    // Hapus penilai lama jika ada
    $assessment->assessmentAssessors()->delete();

    // 1. Assign Dosen Pembimbing & Kirim Email
    $dosen = Assessor::find($request->dosen_id);
    $dosenToken = Str::uuid();
    
    $assessmentDosen = AssessmentAssessor::create([
        'assessment_id' => $assessment->assessment_id,
        'assessor_id' => $dosen->assessor_id,
        'token' => $dosenToken,
    ]);

    // ✅ FIX: REFRESH DATA DARI DATABASE SEBELUM KIRIM EMAIL
    $assessmentDosenFresh = AssessmentAssessor::find($assessmentDosen->id);

    // Kirim email ke dosen
    try {
        Mail::to($dosen->email)->send(new AssessmentInvitation($assessmentDosenFresh));
        $emailDosenStatus = '✅ Email terkirim';
    } catch (\Exception $e) {
        $emailDosenStatus = '❌ Email gagal: ' . $e->getMessage();
    }

    // 2. Assign Mentor (jika magang) & Kirim Email
    $emailMentorStatus = '';
    if ($assessment->isMagang() && $request->mentor_id) {
        $mentor = Assessor::find($request->mentor_id);
        $mentorToken = Str::uuid();
        
        $assessmentMentor = AssessmentAssessor::create([
            'assessment_id' => $assessment->assessment_id,
            'assessor_id' => $mentor->assessor_id,
            'token' => $mentorToken,
        ]);

        // ✅ FIX: REFRESH DATA DARI DATABASE
        $assessmentMentorFresh = AssessmentAssessor::find($assessmentMentor->id);

        // ✅ FIX: TAMBAH DELAY 3 DETIK SEBELUM KIRIM EMAIL MENTOR
        sleep(seconds: 10);

        // Kirim email ke mentor
        try {
            Mail::to($mentor->email)->send(new AssessmentInvitation($assessmentMentorFresh));
            $emailMentorStatus = '✅ Email terkirim';
        } catch (\Exception $e) {
            $emailMentorStatus = '❌ Email gagal: ' . $e->getMessage();
        }
    }

    // 3. Assign Diri Sendiri (otomatis) - TIDAK PERLU EMAIL
    $diriToken = Str::uuid();
    $diriSendiri = Assessor::create([
        'nama' => $assessment->user->name,
        'role' => 'diri_sendiri',
        'email' => $assessment->user->email,
    ]);

    AssessmentAssessor::create([
        'assessment_id' => $assessment->assessment_id,
        'assessor_id' => $diriSendiri->assessor_id,
        'token' => $diriToken,
    ]);

    // Update status assessment
    $assessment->update(['status' => 'in_review']);

    // Prepare success message dengan status email
    $successMessage = 'Penilai berhasil ditugaskan! ';
    $successMessage .= 'Dosen: ' . $emailDosenStatus . '. ';
    if ($emailMentorStatus) {
        $successMessage .= 'Mentor: ' . $emailMentorStatus . '. ';
    }

    return redirect()->route('admin.assessments.show', $assessment)
        ->with('success', $successMessage);
}

    /**
     * Kirim link assessment ke penilai (placeholder)
     */
    private function sendAssessmentLinks(AssessmentAssessor $assessmentAssessor, $token)
    {
        $assessmentLink = route('user.assessment.fill', $token);
        
        // Contoh kirim email (bisa diimplementasi nanti)
        // Mail::to($assessmentAssessor->assessor->email)->send(new AssessmentInvitation($assessmentLink));
        
        logger("Link untuk {$assessmentAssessor->assessor->nama}: {$assessmentLink}");
    }

    /**
     * Update status assessment
     */
    public function updateStatus(Request $request, Assessment $assessment)
    {
        $request->validate([
            'status' => 'required|in:draft,in_review,completed',
        ]);

        $assessment->update([
            'status' => $request->status,
            'completed_at' => $request->status === 'completed' ? now() : null,
        ]);

        return redirect()->back()->with('success', 'Status assessment berhasil diupdate.');
    }
    // Tambah method ini di AdminAssessmentController.php

/**
 * Approve retry request dari admin
 */
public function approveRetry(Request $request, Assessment $assessment)
{
    $request->validate([
        'admin_notes' => 'nullable|string|max:500',
    ]);

    try {
        // Update assessment original
        $assessment->update([
            'retry_status' => 'approved',
        ]);

        // Update assessment retry (jika ada)
        $retryAssessment = Assessment::where('parent_assessment_id', $assessment->assessment_id)->first();
        if ($retryAssessment) {
            $retryAssessment->update([
                'retry_status' => 'approved',
                'status' => 'draft', // Siap untuk diisi
            ]);
        }

        // TODO: Kirim notifikasi ke mahasiswa

        return redirect()->route('admin.assessments.show', $assessment)
            ->with('success', 'Permintaan pengulangan berhasil disetujui.');

    } catch (\Exception $e) {
        Log::error('Approve retry failed: ' . $e->getMessage());
        return redirect()->route('admin.assessments.show', $assessment)
            ->with('error', 'Gagal menyetujui pengulangan. Silakan coba lagi.');
    }
}

/**
 * Reject retry request dari admin
 */
public function rejectRetry(Request $request, Assessment $assessment)
{
    $request->validate([
        'rejection_reason' => 'required|string|max:500',
    ]);

    try {
        // Update assessment original
        $assessment->update([
            'retry_status' => 'rejected',
            'retry_reason' => $request->rejection_reason, // Override dengan alasan rejection
        ]);

        // Update/delete assessment retry
        $retryAssessment = Assessment::where('parent_assessment_id', $assessment->assessment_id)->first();
        if ($retryAssessment) {
            $retryAssessment->update([
                'retry_status' => 'rejected',
            ]);
            // Atau bisa di-delete: $retryAssessment->delete();
        }

        // TODO: Kirim notifikasi ke mahasiswa

        return redirect()->route('admin.assessments.show', $assessment)
            ->with('success', 'Permintaan pengulangan berhasil ditolak.');

    } catch (\Exception $e) {
        Log::error('Reject retry failed: ' . $e->getMessage());
        return redirect()->route('admin.assessments.show', $assessment)
            ->with('error', 'Gagal menolak pengulangan. Silakan coba lagi.');
    }
}

/**
 * List semua retry requests pending untuk admin
 */
public function retryRequests()
{
    $pendingRequests = Assessment::where('retry_status', 'pending')
        ->with(['user', 'parentAssessment'])
        ->latest()
        ->paginate(10);

    return view('Admin.Assessment.retry-requests', compact('pendingRequests'));
}
}