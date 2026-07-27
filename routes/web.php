<?php

use Illuminate\Support\Facades\Route;
use App\Exports\TracerExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EventAttendanceExport;
use App\Http\Controllers\TracerAdminController;
use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TalentIncubatorController;
use App\Http\Controllers\TracerStudyController;
use App\Http\Controllers\AdminAssessmentController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AssessmentFillController;
use App\Http\Controllers\AssessmentResultController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\AssessorController;
use App\Http\Controllers\EventController;

Route::prefix('')->name('user.')->group(function () {

    /** Bagian Login Register User */
    Route::get('/login',    [UserController::class, 'showLogin'])->name('login');
    Route::post('/login',   [UserController::class, 'login']);
    Route::get('/register', [UserController::class, 'showRegister'])->name('register');
    Route::post('/register',[UserController::class, 'register']);
    Route::get('/verify-otp', [UserController::class, 'showVerifyOtpForm'])->name('auth.verify-otp.form');
    Route::post('/verify-otp', [UserController::class, 'verifyOtp'])->name('auth.verify-otp');
    Route::post('/resend-otp', [UserController::class, 'resendOtp'])->name('auth.resend-otp');
    Route::post('/logout',  [UserController::class, 'logout'])->name('logout');

    /** */
    Route::get('/berita', [HomeController::class, 'newsIndex'])->name('berita.index');   
    Route::get('/career-tips', [HomeController::class, 'CareerTips'])->name('career_tips.index');
    Route::get('/career', [HomeController::class, 'Career'])->name('career.index');
    Route::get('/events', [HomeController::class, 'showEvents'])->name('events.index');
    Route::get('/tracer-study', [TracerStudyController::class, 'view'])->name('tracer.index');
    Route::get('/tracer-study-public', [TracerStudyController::class, 'publicView'])->name('tracer.public');
    Route::get('/about-me', [InformationController::class, 'indexAbout'])->name('about.me');
    Route::get('/api/about-me', [InformationController::class, 'getAboutMeData']);
    Route::get('/partners', [InformationController::class, 'userPartner'])->name('partners.indexUser');
    Route::get('/visi-misi', [InformationController::class, 'userVisiMisi'])->name('user.visi-misi');

    Route::post('/dismiss-warning', function () { 
        session()->forget('warning');
        session()->forget('redirect_to');
        return response()->json(['status' => 'ok']);
    })->name('warning.dismiss');

    /** Bagian Mengisi Assesment */
    Route::get('/get-tokens/{assessment_id}', function($assessmentId) {
        $tokens = \App\Models\AssessmentAssessor::where('assessment_id', $assessmentId)->with('assessor')->get()->map(function($aa) {
            return [
                'penilai' => $aa->assessor->nama,
                'role' => $aa->assessor->role,
                'token' => $aa->token,
                'link' => url("/assessment/fill/{$aa->token}"),
                'has_responded' => $aa->has_responded ? 'Ya' : 'Tidak'
            ];
        });
        return response()->json($tokens);   
    });
    Route::get('/assessment/fill/{token}', [AssessmentFillController::class, 'show'])->name('user.assessment.fill');
    Route::post('/assessment/fill/{token}', [AssessmentFillController::class, 'store'])->name('user.assessment.fill');
    Route::post('/assessment/{assessment}/retry-request', [AssessmentController::class, 'storeRetryRequest'])->name('user.assessment.retry-request');   
   
    
    // Preview route untuk testing (hapus di production)
    // Route::get('/assessment/preview', [AssessmentFillController::class, 'preview'])->name('assessment.preview');


    // Area terproteksi 
    Route::middleware(['user','profile'])->group(function () {
        /** Dashboard Untuk User */
        Route::get('/riwayat', [HomeController::class, 'indexDashboard'])->name('dashboard');
        /** Bagian Berita Artikel dan Career Tips */
        Route::get('/articles/{news_id}', [HomeController::class, 'ArticleDetails'])->name('artikel.detail');
        Route::get('/berita/{slug}', [HomeController::class, 'Newsdetails'])->name('berita.detail');
        Route::get('/career-tips/{news_id}', [HomeController::class, 'CareerTipsdetails'])->name('career_tips.detail');
        Route::get('/career-detail/{job_id}', [HomeController::class, 'Careerdetails'])->name('career.detail');
        /** Bagian Career */
        Route::get('/jobs/{job_id}/apply', [HomeController::class, 'createJobApplication'])->name('job.apply');
        Route::post('/jobs/{job_id}/apply', [HomeController::class, 'jobApplication'])->name('job.apply.store');
        /** Bagian Event */
        // Route::post('/events/{eventId}/register', [EventController::class, 'eventRegistration'])->name('user.events.register');
        Route::post('/events/{eventId}/register', [HomeController::class, 'eventRegistration'])->name('events.register');
        Route::get('/events/{id}', [HomeController::class, 'eventDetails'])->name('events.show');
        /** Bagian Profil User */
        Route::get('/profile/edit', [HomeController::class, 'showprofile'])->name('profile.edit');
        Route::put('/profile/update', [HomeController::class, 'update'])->name('profile.update');
        
        /** Bagian Tallent incubator */
Route::get('/riwayat', [HomeController::class, 'indexUserDashboard'])->name('dashboard');
    Route::delete('/job-application/{id}/cancel', [HomeController::class, 'cancelJobApplication'])->name('job.cancel');
    Route::put('/event-registration/{id}/cancel', [HomeController::class, 'cancelEventRegistration'])->name('event.cancel');

        /** Bagian Tallent incubator */
        Route::get('/achievements', [HomeController::class, 'achievements'])->name('achievements.index');
        Route::get('/achievements/create', [HomeController::class, 'createachievements'])->name('achievements.create');
        Route::post('/achievements', [HomeController::class, 'storeachievements'])->name('achievements.store');
        Route::get('/achievements/{id}/edit', [HomeController::class, 'editachievements'])->name('achievements.edit');
        Route::put('/achievements/{id}', [HomeController::class, 'updateachievements'])->name('achievements.update');
        Route::delete('/achievements/{id}', [HomeController::class, 'destroyachievements'])->name('achievements.destroy');
        Route::get('/talents', [HomeController::class, 'indextallent'])->name('talents.index');
        Route::post('/like/{id}', [HomeController::class, 'like'])->name('like');
        Route::post('/unlike/{id}', [HomeController::class, 'unlike'])->name('unlike');
        Route::post('/user/project/{id}/toggle-like', [HomeController::class, 'toggleLike'])->name('user.project.toggle-like');
        
        
        /** Bagian Tracer Study */
        Route::get('/tracer-study/{section}', [TracerStudyController::class, 'showSection'])->name('section');
        Route::post('/section/{section}', [TracerStudyController::class, 'submitSection'])->name('submit');
        Route::get('/thank-you', [TracerStudyController::class, 'thankYou'])->name('thankyou');
        
        /** Bagian Assesment */    
        Route::get('/assessment', [AssessmentController::class, 'create'])->name('assessment.create');
        Route::post('/assessment', [AssessmentController::class, 'store'])->name('assessment.store');
        Route::get('/assessment/success/{assessment}', [AssessmentController::class, 'success'])->name('assessment.success');
        Route::get('/my-assessments', [AssessmentController::class, 'index'])->name('assessment.index');
        Route::get('/my-assessments/{assessment}', [AssessmentController::class, 'show'])->name('assessment.show');
        Route::post('/assessment/{assessment}/retry-request', [AssessmentController::class, 'storeRetryRequest'])->name('assessment.retry-request');       
        Route::get('/my-assessments/{assessment}/export-pdf', [AssessmentController::class, 'exportPdf'])->name('assessment.export-pdf');
    });
});
             
               
               

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
        
    // Area terproteksi    
    Route::middleware(['admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        
            /** Register Admin*/
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register',[AuthController::class, 'register']);

            /** Bagian Admin Career */
        Route::get('lowongan/dashboard', [JobController::class, 'dashboard'])->name('jobs.dashboard');
        Route::get('lowongan', [JobController::class, 'index'])->name('jobs.index');
        Route::get('lowongan/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('lowongan', [JobController::class, 'store'])->name('jobs.store');
        Route::get('lowongan/{id}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('lowongan/{id}', [JobController::class, 'update'])->name('jobs.update');
        Route::delete('lowongan/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');
        Route::get('lowongan/{jobId}/applicants', [JobController::class, 'applicants'])->name('jobs.applicants');
        Route::get('lowongan/{jobId}/export', [JobController::class, 'exportApplicants'])->name('jobs.export');
        Route::get('admin/lowongan/{id}/export-applicants', [JobController::class, 'exportApplicants'])->name('jobs.export_applicants');
        
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');
        Route::get('/events/{eventId}/participants', [EventController::class, 'participants'])->name('events.participants');
        Route::put('/events/{eventId}/participants/{regId}', [EventController::class, 'updateParticipant'])->name('events.participants.update');
        Route::delete('/events/{eventId}/participants/{regId}', [EventController::class, 'deleteParticipant'])->name('events.participants.delete');
        Route::get('/admin/events/{eventId}/export-attendance', function($eventId) {$filename = 'daftar_hadir_event_' . $eventId . '_' . date('Ymd_His') . '.xlsx';
    return Excel::download(new EventAttendanceExport($eventId), $filename);
})->name('events.export.attendance');

          /**Cek route dosen */
    Route::get('/dosen', [AssessorController::class, 'index'])->name('dosen.index');
    Route::get('/dosen/tambah', [AssessorController::class, 'createDosen'])->name('dosen.create');
    Route::post('/dosen/tambah', [AssessorController::class, 'storeDosen'])->name('dosen.store');
    Route::get('/dosen/{id}/edit', [AssessorController::class, 'editDosen'])->name('dosen.edit');
    Route::put('/dosen/{id}', [AssessorController::class, 'updateDosen'])->name('dosen.update');
    Route::delete('/dosen/{id}', [AssessorController::class, 'destroyDosen'])->name('dosen.destroy');

    /** Cek Route Mentor */
    Route::get('/mentor', [AssessorController::class, 'mentorIndex'])->name('mentor.index');
    Route::get('/mentor/tambah', [AssessorController::class, 'createMentor'])->name('mentor.create');
    Route::post('/mentor/tambah', [AssessorController::class, 'storeMentor'])->name('mentor.store');
    Route::get('/mentor/{id}/edit', [AssessorController::class, 'editMentor'])->name('mentor.edit');
    Route::put('/mentor/{id}', [AssessorController::class, 'updateMentor'])->name('mentor.update');
    Route::delete('/mentor/{id}', [AssessorController::class, 'destroyMentor'])->name('mentor.destroy');
            /** Bagian Berita dan Article */
        Route::get('/dashboard', [AdminController::class,'index'])->name('home');
        Route::get('/news', [NewsController::class, 'index'])->name('news.index');
        Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('/news', [NewsController::class, 'store'])->name('news.store');
        Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{news}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');

            /** Bagian Tracer Setting */
            // Tracer Study Admin{
        // Dashboard
        Route::get('/tracer', [TracerAdminController::class, 'index'])->name('tracer.index');
        
        // Alumni list
        Route::get('/tracer/alumni', [TracerAdminController::class, 'alumniList'])->name('tracer.alumni');
        Route::get('/tracer/alumni/{userId}', [TracerAdminController::class, 'alumniDetail'])->name('tracer.alumni.detail');
        Route::get('/tracer/export', [TracerAdminController::class, 'export'])->name('export');
        
        // Kelola pertanyaan
        Route::get('/tracer/questions', [TracerAdminController::class, 'questionsIndex'])->name('tracer.questions');
        Route::get('/tracer/questions/create', [TracerAdminController::class, 'questionsCreate'])->name('tracer.questions.create');
        Route::post('/tracer/questions', [TracerAdminController::class, 'questionsStore'])->name('tracer.questions.store');
        Route::get('/tracer/questions/{id}/edit', [TracerAdminController::class, 'questionsEdit'])->name('tracer.questions.edit');
        Route::put('/tracer/questions/{id}', [TracerAdminController::class, 'questionsUpdate'])->name('tracer.questions.update');
        Route::delete('/tracer/questions/{id}', [TracerAdminController::class, 'questionsDestroy'])->name('tracer.questions.destroy');
        
        // Pengaturan periode
        Route::get('/tracer/settings', [TracerAdminController::class, 'settings'])->name('tracer.settings');
        Route::put('/tracer/settings', [TracerAdminController::class, 'settingsUpdate'])->name('tracer.settings.update');
        
        
   
        Route::get('/tracer/export', function () { return Excel::download(new TracerExport, 'tracer_study.xlsx'); })->name('tracer.export');
        
        
            /** Bagian Assesment */ 
        Route::get('/assessments', [AdminAssessmentController::class, 'index'])->name('assessments.index');
        Route::get('/assessments/{assessment}', [AdminAssessmentController::class, 'show'])->name('assessments.show');
        Route::post('/assessments/{assessment}/assign', [AdminAssessmentController::class, 'assignAssessors'])->name('assessments.assign');
        Route::post('/assessments/{assessment}/status', [AdminAssessmentController::class, 'updateStatus'])->name('assessments.update-status');
        Route::get('/assessments-retry-requests', [AdminAssessmentController::class, 'retryRequests'])->name('assessments.retry-requests');
        Route::post('/assessments/{assessment}/approve-retry', [AdminAssessmentController::class, 'approveRetry'])->name('assessments.approve-retry');
        Route::post('/assessments/{assessment}/reject-retry', [AdminAssessmentController::class, 'rejectRetry'])->name('assessments.reject-retry');
        Route::get('/assessments/{assessment}/result', [AssessmentResultController::class, 'show'])->name('assessments.result');
        Route::get('/assessments/{assessment}/export-pdf', [AssessmentResultController::class, 'exportPdf'])->name('assessments.export-pdf');
        Route::post('/assessments/{assessment}/complete', [AssessmentResultController::class, 'complete'])->name('assessments.complete');

            /** Bagian About Me */
        Route::get('/about-me/edit', [InformationController::class, 'editAbout'])->name('about-me.edit');
        Route::put('/about-me/update', [InformationController::class, 'updateAbout'])->name('about-me.update');

        /** Bagian VisiMIsi */
        Route::get('/misi', [InformationController::class, 'indexMisi'])->name('misi.index');
        Route::get('/misi/edit', [InformationController::class, 'editMisi'])->name('misi.edit');
        Route::put('/misi/update', [InformationController::class, 'updateMisi'])->name('misi.update');
        Route::patch('/misi/toggle-status', [InformationController::class, 'toggleStatusMisi'])->name('misi.toggle');
        Route::get('/visi', [InformationController::class, 'indexVisi'])->name('visi.index');
        Route::get('/visi/edit', [InformationController::class, 'editVisi'])->name('visi.edit');
        Route::put('/visi/update', [InformationController::class, 'updateVisi'])->name('visi.update');
        Route::patch('/visi/toggle-status', [InformationController::class, 'toggleStatusVisi'])->name('visi.toggle');
            /** Bagian Partner */
        Route::get('partners', [InformationController::class, 'indexPartner'])->name('partners.index');
        Route::get('partners/create', [InformationController::class, 'createPartner'])->name('partners.create');
        Route::post('partners', [InformationController::class, 'storePartner'])->name('partners.store');
        Route::get('partners/{partner}/edit', [InformationController::class, 'editPartner'])->name('partners.edit');
        Route::put('partners/{partner}', [InformationController::class, 'updatePartner'])->name('partners.update');
        Route::delete('partners/{partner}', [InformationController::class, 'destroyPartner'])->name('partners.destroy');

            /** Bagian Banners */
        Route::get('/banners', [InformationController::class, 'indexBanner'])->name('banners.index');
        Route::get('/banners/create', [InformationController::class, 'createBanner'])->name('banners.create');
        Route::post('/banners', [InformationController::class, 'storeBanner'])->name('banners.store');
        Route::get('/banners/{id}/edit', [InformationController::class, 'editBanner'])->name('banners.edit');
        Route::put('/banners/{id}', [InformationController::class, 'updateBanner'])->name('banners.update');
        Route::delete('/banners/{id}', [InformationController::class, 'destroyBanner'])->name('banners.destroy');
        Route::post('/banners/{id}/toggle-status', [InformationController::class, 'toggleStatusBanner'])->name('banners.toggle-status');
            
        
    });

});

    
    // Tracer
    // Route::get('/', [TracerController::class, 'index'])->name('tracer.index');
    // Route::post('/section', [TracerController::class, 'storeSection'])->name('tracer.section.store');
    // Route::put('/section/{id}', [TracerController::class, 'updateSection'])->name('tracer.section.update');
    // Route::delete('/section/{id}', [TracerController::class, 'deleteSection'])->name('tracer.section.delete');
    // Route::post('/question', [TracerController::class, 'storeQuestion'])->name('tracer.question.store');
    // Route::put('/question/{id}', [TracerController::class, 'updateQuestion'])->name('tracer.question.update');
    // Route::delete('/question/{id}', [TracerController::class, 'deleteQuestion'])->name('tracer.question.delete');
    // Route::get('/export', [TracerController::class, 'export'])->name('tracer.export');

// Tracer
        // Route::get('tracer', [TracerController::class, 'adminIndex'])->name('tracer.index');
        // Route::post('tracer/question', [TracerController::class, 'storeQuestion'])->name('tracer.storeQuestion');
        // Route::post('tracer/option', [TracerController::class, 'storeOption'])->name('tracer.storeOption');
        // Route::get('/tracer/results', [TracerController::class, 'showResults'])->name('tracer.results');
        // Route::get('/tracer/export', [TracerController::class, 'exportResults'])->name('tracer.export');

        
Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/talent-incubator', [TalentIncubatorController::class,'publicIndex'])->name('talent.public');
Route::get('/2', [TalentIncubatorController::class,'index'])->name('talent.index');

Route::get('/ihi', function () {
    return view('dashboard'); // halaman depan
})->name('landing.1');

Route::get('/1', function () {
    return view('views.tess'); // halaman depan
})->name('landing.2');
Route::get('/1.1', function () {
    return view('layouts.app'); // halaman depan
})->name('nav.1');
Route::get('/1.2', function () {
    return view('layouts.app1'); // halaman depan
})->name('nav.2');



// Route::get('/get-tokens/{assessment_id}', function($assessmentId) {
//     $tokens = \App\Models\AssessmentAssessor::where('assessment_id', $assessmentId)
//         ->with('assessor')
//         ->get()
//         ->map(function($aa) {
//             return [
//                 'penilai' => $aa->assessor->nama,
//                 'role' => $aa->assessor->role,
//                 'token' => $aa->token,
//                 'link' => url("/assessment/fill/{$aa->token}"),
//                 'has_responded' => $aa->has_responded ? 'Ya' : 'Tidak'
//             ];
//         });
    
//     return response()->json($tokens);
// });