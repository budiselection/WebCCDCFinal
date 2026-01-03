<?php

namespace App\Mail;

use App\Models\AssessmentAssessor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AssessmentInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public $assessmentAssessor;
    public $assessmentLink;
    public $assessment;

    public function __construct(AssessmentAssessor $assessmentAssessor)
    {
        $this->assessmentAssessor = $assessmentAssessor;
        $this->assessment = $assessmentAssessor->assessment;
        $this->assessmentLink = route('user.assessment.fill', $assessmentAssessor->token);
    }

    public function build()
    {
        return $this->subject('Undangan Penilaian Assessment - ' . $this->assessment->user->name)
                    ->view('emails.assessment_invitation');
    }
}