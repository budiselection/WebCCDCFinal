<?php

namespace App\Http\Controllers;

use App\Models\TracerQuestion;
use App\Models\TracerQuestionAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TracerController1 extends Controller
{


    public function showForm()
{
    if (!Auth::check()) {
        return redirect()->route('user.login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $user = Auth::user();

    $questions = TracerQuestion::orderByRaw("
        CASE section 
            WHEN 'A' THEN 1
            WHEN 'B' THEN 2 
            WHEN 'C1' THEN 3
            WHEN 'C2' THEN 4
            WHEN 'C3' THEN 5
            WHEN 'C4' THEN 6
            WHEN 'D' THEN 7
            WHEN 'E' THEN 8
            WHEN 'F' THEN 9
            WHEN 'G' THEN 10
            ELSE 11
        END
    ")->orderBy('code')->get()->groupBy('section');

   
    $this->autoSaveUserData($user, $questions['A'] ?? []);
    $existingAnswers = $user->tracerAnswers()->get()->keyBy('question_id');
    return view('User.Tracer.form', compact('questions', 'existingAnswers', 'user'));
}
private function autoSaveUserData($user, $sectionAQuestions)
{
    foreach ($sectionAQuestions as $question) {
        $autoFillValue = '';

        switch ($question->code) {
            case 'A1': $autoFillValue = $user->name; break;
            case 'A2': $autoFillValue = $user->nim; break;
            case 'A4': $autoFillValue = $user->jurusan; break;
            case 'A5': $autoFillValue = $user->graduation_year; break;
            case 'A7': $autoFillValue = $user->email; break;
        }

        // tambahkan debug
        Log::info("AutoFill {$question->code} = " . ($autoFillValue ?: 'NULL'));

        TracerQuestionAnswer::updateOrCreate(
            [
                'user_id' => $user->user_id,
                'question_id' => $question->question_id,
            ],
            [
                'section' => $question->section,
                'answer_text' => $autoFillValue ?? ''
            ]
        );
    }
}



    public function submitForm(Request $request)
    {
        $user = Auth::user();

        $questions = TracerQuestion::all();
        

        foreach ($questions as $q) {
            $fieldName = 'question_' . $q->question_id;
            $value = $request->input($fieldName);

            if ($value !== null) {
                TracerQuestionAnswer::updateOrCreate(
                    [
                        'user_id' => $user->user_id,
                        'question_id' => $q->question_id
                    ],
                    [
                        'answer_text' => $value
                    ]
                );
            }
        }
        
        
        

        return redirect()->route('user.tracer-study.thank-you')->with('success', 'Data tracer study berhasil disimpan');
    }

    public function thankYou()
    {
        return view('User.Tracer.thankyou');
    }
}