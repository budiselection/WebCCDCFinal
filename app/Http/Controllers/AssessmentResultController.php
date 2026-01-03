<?php
// app/Http\Controllers/AssessmentResultController.php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Question;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AssessmentResultController extends Controller
{
        /**
        * Hitung level untuk setiap kompetensi
        */
        public function calculateCompetencyLevels($assessment, $questions)
        {
             $competencies = [
        'A. Integrity' => [1, 2, 3],
        'B. Communication' => [4, 5, 6],
        'C. Innovation & Creativity' => [7, 8, 9],
        'D. Teamwork' => [10, 11, 12],
        'E. Customer Orientation' => [13, 14, 15],
        'F. Leadership' => [16, 17, 18],
        'G. Business Acumen' => [19, 20, 21],
        'H. Problem Solving & Decision Making' => [22, 23, 24],
        'I. Achievement Orientation' => [25, 26, 27],
        'J. Strategic Thinking' => [28, 29, 30]
    ];

    $results = [];

    foreach ($competencies as $competencyName => $questionIds) {
        $achievedLevel = 0;

        // Check dari level tertinggi (3) ke terendah (1)
        for ($level = 3; $level >= 1; $level--) {
            $questionId = $questionIds[$level - 1];
            $questionAnswers = $assessment->answers->where('question_id', $questionId);

            // Semua penilai harus setuju untuk mencapai level ini
            $allAgree = true;

            $dosenAnswer = $questionAnswers->where('assessmentAssessor.assessor.role', 'dosen')->first();
            $mentorAnswer = $questionAnswers->where('assessmentAssessor.assessor.role', 'mentor')->first();
            $diriAnswer = $questionAnswers->where('assessmentAssessor.assessor.role', 'diri_sendiri')->first();

            // Check dosen
            if ($dosenAnswer && !$dosenAnswer->answer) $allAgree = false;
            // Check mentor (jika magang)
            if ($assessment->isMagang() && $mentorAnswer && !$mentorAnswer->answer) $allAgree = false;
            // Check diri sendiri
            if ($diriAnswer && !$diriAnswer->answer) $allAgree = false;

            if ($allAgree) {
                $achievedLevel = $level;
                break;
            }
        }

        $results[] = [
            'competency' => $competencyName,
            'achieved_level' => $achievedLevel,
            'questions' => [
                'level_1' => $assessment->answers->where('question_id', $questionIds[0])->first(),
                'level_2' => $assessment->answers->where('question_id', $questionIds[1])->first(),
                'level_3' => $assessment->answers->where('question_id', $questionIds[2])->first(),
            ]
        ];
    }

    return $results;
    }
    /**
     * Show hasil assessment
     */
    public function show(Assessment $assessment)
    {
          $assessment->load([
        'user',
        'assessmentAssessors.assessor',
        'answers.assessmentAssessor.assessor', 
        'answers.question'
    ]);

    // Get semua pertanyaan aktif
    $questions = Question::where('is_active', true)->orderBy('question_id')->get();

    // Hitung hasil untuk setiap pertanyaan (detail)
    $results = $this->calculateResults($assessment, $questions);

    // 🎯 BAGIAN 3: HITUNG COMPETENCY RESULTS UNTUK DIPASS KE VIEW
    $competencyResults = $this->calculateCompetencyLevels($assessment, $questions);

    // Hitung statistik
    $statistics = $this->calculateStatistics($results, $assessment);

    return view('Admin.Assessment.result', compact(
        'assessment','questions','results','competencyResults','statistics'
    ));
    }

    /**
     * Hitung hasil assessment
     */
    private function calculateResults(Assessment $assessment, $questions)
    {
        $results = [];

        foreach ($questions as $question) {
            // Get semua jawaban untuk pertanyaan ini
            $questionAnswers = $assessment->answers->where('question_id', $question->question_id);

            // Get jawaban per penilai
            $dosenAnswer = $questionAnswers->firstWhere('assessmentAssessor.assessor.role', 'dosen');
            $mentorAnswer = $questionAnswers->firstWhere('assessmentAssessor.assessor.role', 'mentor');
            $diriAnswer = $questionAnswers->firstWhere('assessmentAssessor.assessor.role', 'diri_sendiri');

            // Hitung hasil: semua harus setuju = 1, else 0
            $result = 1;
            
            if ($dosenAnswer && !$dosenAnswer->answer) $result = 0;
            if ($mentorAnswer && !$mentorAnswer->answer) $result = 0;
            if ($diriAnswer && !$diriAnswer->answer) $result = 0;

            $results[] = [
                'question' => $question,
                'dosen' => $dosenAnswer,
                'mentor' => $mentorAnswer,
                'diri_sendiri' => $diriAnswer,
                'result' => $result,
            ];
        }

        return $results;
    }

    /**
     * Hitung statistik
     */
    private function calculateStatistics($results, Assessment $assessment)
    {
        $totalQuestions = count($results);
        $approvedQuestions = collect($results)->where('result', 1)->count();
        $rejectedQuestions = $totalQuestions - $approvedQuestions;
        
        $approvalRate = $totalQuestions > 0 ? round(($approvedQuestions / $totalQuestions) * 100, 2) : 0;

        // Hitung response rate penilai
        $totalAssessors = $assessment->assessmentAssessors->count();
        $respondedAssessors = $assessment->assessmentAssessors->where('has_responded', true)->count();
        $responseRate = $totalAssessors > 0 ? round(($respondedAssessors / $totalAssessors) * 100, 2) : 0;

        return [
            'total_questions' => $totalQuestions,
            'approved_questions' => $approvedQuestions,
            'rejected_questions' => $rejectedQuestions,
            'approval_rate' => $approvalRate,
            'total_assessors' => $totalAssessors,
            'responded_assessors' => $respondedAssessors,
            'response_rate' => $responseRate,
        ];
    }

    /**
     * Export PDF
     */
    /**
     * Export PDF
     */
    public function exportPdf(Assessment $assessment)
    {
        $assessment->load([
            'user',
            'assessmentAssessors.assessor', 
            'answers.assessmentAssessor.assessor',
            'answers.question'
        ]);

        $questions = Question::where('is_active', true)
            ->orderBy('question_id')
            ->get();

        $results = $this->calculateResults($assessment, $questions);
        $statistics = $this->calculateStatistics($results, $assessment);

        $pdf = Pdf::loadView('admin.assessment.pdf', compact(
            'assessment',
            'questions',
            'results', 
            'statistics'
        ));

        return $pdf->download("assessment-result-{$assessment->assessment_id}.pdf");
    }

    /**
     * Mark assessment as completed
     */
    public function complete(Assessment $assessment)
    {
        $assessment->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()->route('admin.assessments.result', $assessment)
            ->with('success', 'Assessment telah ditandai sebagai selesai.');
    }
}