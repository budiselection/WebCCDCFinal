<?php

namespace App\Http\Controllers;

use App\Models\AssessmentAssessor;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
class AssessmentFillController extends Controller
{
    /**
     * Show form penilaian untuk penilai berdasarkan token
     */
    public function show($token)
    {
        $assessmentAssessor = AssessmentAssessor::with([
            'assessment.user',
            'assessor', 
            'assessment.questions'
        ])->where('token', $token)->firstOrFail();

        // Cek apakah sudah mengisi
        if ($assessmentAssessor->has_responded) {
            return view('Assessment.already_submitted', compact('assessmentAssessor'));
        }

        $questions = Question::where('is_active', true)
            ->orderBy('question_id')
            ->get();

        return view('Assessment.fill', compact('assessmentAssessor', 'questions'));
    }

    /**
     * Store jawaban dari penilai
     */
    public function store(Request $request, $token)
    {
        $assessmentAssessor = AssessmentAssessor::with(['assessment'])
            ->where('token', $token)
            ->firstOrFail();

        // Cek apakah sudah mengisi
        if ($assessmentAssessor->has_responded) {
            return redirect()->back()->with('error', 'Anda sudah mengisi penilaian ini.');
        }

        $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|in:1,0',
        ]);

        // Simpan semua jawaban
        foreach ($request->answers as $questionId => $answerValue) {
            Answer::create([
                'assessment_id' => $assessmentAssessor->assessment_id,
                'question_id' => $questionId,
                'assessment_assessor_id' => $assessmentAssessor->id,
                'answer' => (bool) $answerValue,
            ]);
        }

        // Update status penilai
        $assessmentAssessor->update([
            'has_responded' => true,
            'responded_at' => now(),
        ]);

        return view('Assessment.thank_you', compact('assessmentAssessor'));
    }

    /**
     * Preview form penilaian (untuk testing)
     */
    public function preview()
    {
        // For testing purposes only
        $questions = Question::where('is_active', true)
            ->orderBy('question_id')
            ->get();

        return view('Assessment.fill_preview', compact('questions'));
    }
}