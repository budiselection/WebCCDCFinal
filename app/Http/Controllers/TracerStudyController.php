<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\TracerQuestion;
use App\Models\TracerQuestionAnswer;
use App\Models\TracerSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TracerStudyController extends Controller
{
    /** @var array daftar section valid */
    private array $validSections = ['A','B','C1','C2','C3','C4','D','E','F','G'];

    /** @var array daftar section sebelumnya */
    private array $prevSection = [
        'B'=>'A','C1'=>'B','C2'=>'B','C3'=>'B','C4'=>'B',
        'D'=>'C1','E'=>'D','F'=>'E','G'=>'F'
    ];

    /**
     * Tampilkan halaman tracer berdasarkan section.
     */
    public function showSection(string $section): View|RedirectResponse
    {
        /// Cek periode di sini
    $setting = TracerSetting::first();
    $now = now();
    $open = $setting && $setting->is_open && $now->between($setting->open_at, $setting->close_at);
    
    // Jika periode tidak aktif, redirect ke landing page dengan pesan error
    if (!$open) {
        return redirect()->route('user.tracer.index')
            ->with('error', 'Maaf, periode pengisian tracer study sedang ditutup.');
    }

        $user = Auth::user();


        if (!$this->isValidPath($user, $section)) {
            return redirect()->route('user.section', ['section' => 'A'])
                ->with('error', 'Akses tidak diizinkan untuk path ini. Silakan selesaikan section sebelumnya.');
        }


        $questions = TracerQuestion::where('section', $section)
            ->orderBy('code')
            ->get();

        // 🚨 PERBAIKAN 2: Handle jika tidak ada questions
        if ($questions->isEmpty()) {
            Log::error("No questions found for section: {$section}");
            return redirect()->route('user.section', ['section' => 'A'])
                ->with('error', 'Data pertanyaan tidak ditemukan untuk section ini.');
        }

        $existingAnswers = $user->tracerAnswers()
            ->whereIn('question_id', $questions->pluck('question_id'))
            ->get()
            ->keyBy('question_id');

        // Auto isi data pengguna saat buka section A
        if ($section === 'A' && $existingAnswers->isEmpty()) {
            $this->autoSaveUserData($user, $questions);
            // Refresh existing answers setelah auto-save
            $existingAnswers = $user->tracerAnswers()
                ->whereIn('question_id', $questions->pluck('question_id'))
                ->get()
                ->keyBy('question_id');
        }

        // Cek apakah tracer dibuka
        $setting = TracerSetting::first();
        $now = now();
        $open = $setting && $setting->is_open && $now->between($setting->open_at, $setting->close_at);

        // 🚨 PERBAIKAN 3: Progress calculation yang akurat
        $selectedB = $user->tracerAnswers()
            ->where('section', 'B')
            ->value('answer_text');

        $activeSections = $this->getActiveSections($selectedB);
        $progressData = $this->calculateProgress($user, $activeSections);

        if (app()->environment('local')) {
            logger("Section: {$section}, Open: " . ($open ? 'true' : 'false'));
            logger("Selected B: {$selectedB}");
            logger("Active Sections: " . json_encode($activeSections));
            logger("Progress Data: " . json_encode($progressData));
        }

        $sections = collect($this->validSections);

        return view('User.Tracer.index', [
            'section'         => $section,
            'sections'        => $sections,
            'questions'       => $questions,
            'existingAnswers' => $existingAnswers,
            'user'            => $user,
            'prevSection'     => $this->prevSection,
            'open'            => $open,
            'progress'        => $progressData['progress'],
            'setting'         => $setting,
            'done'            => $progressData['done'],
            'total'           => $progressData['total'],
            'pct'             => $progressData['pct'],
            'activeSections'  => $activeSections // 🆕 Untuk navigasi di view
        ]);
    }

    /**
     * Simpan jawaban tiap section.
     */
    public function submitSection(Request $request, string $section): RedirectResponse
    {
        if (!in_array($section, $this->validSections)) {
            return $this->handleInvalidSection();
        }

        $user = Auth::user();

        // 🚨 PERBAIKAN 4: Validasi path sebelum submit
        if (!$this->isValidPath($user, $section)) {
            return redirect()->route('user.section', ['section' => 'A'])
                ->with('error', 'Akses tidak diizinkan untuk path ini.');
        }

        $questions = TracerQuestion::where('section', $section)->get();

        // Validasi dinamis
        $rules = [];
        $customMessages = [];
        
        foreach ($questions as $q) {
            $key = 'question_' . $q->question_id;
            $rules[$key] = $q->is_required ? 'required|string|max:500' : 'nullable|string|max:500';
            
            if ($q->code === 'A7') {
                $rules[$key] .= '|email';
                $customMessages[$key . '.email'] = 'Format email tidak valid.';
            }
            
            if ($q->is_required) {
                $customMessages[$key . '.required'] = 'Pertanyaan ini wajib diisi.';
            }
        }
        
        $request->validate($rules, $customMessages);

        // Simpan jawaban
        foreach ($questions as $q) {
            $value = trim($request->input('question_' . $q->question_id));
            $value = $value === '' ? null : strip_tags($value);

            TracerQuestionAnswer::updateOrCreate(
                ['user_id' => $user->user_id, 'question_id' => $q->question_id],
                ['answer_text' => $value, 'section' => $section]
            );
        }

        // Tentukan section berikutnya
        $next = $this->getNextSection($section, $request);

        // Redirect ke thank you page jika selesai
        if ($next === 'thank-you') {
            return redirect()->route('user.thankyou')
                ->with('success', 'Selamat! Anda telah menyelesaikan tracer study.');
        }

        return redirect()->route('user.section', ['section' => $next])
            ->with('success', 'Data berhasil disimpan.');
    }

    /**
     * 🚨 METHOD BARU: Validasi path user
     */
    private function isValidPath($user, $section): bool
    {
        // Section A dan B selalu boleh diakses
        if ($section === 'A' || $section === 'B') {
            return true;
        }

        // Untuk section lainnya, harus sudah selesai section B
        $hasCompletedB = $user->tracerAnswers()->where('section', 'B')->exists();
        if (!$hasCompletedB) {
            return false;
        }

        // Dapatkan jawaban user di section B
        $bAnswer = $user->tracerAnswers()
            ->where('section', 'B')
            ->value('answer_text');

        if (!$bAnswer) {
            return false;
        }

        // Tentukan path yang diizinkan berdasarkan pilihan di B
        $allowedPaths = [
            'Bekerja' => ['C1', 'D', 'E', 'F', 'G'],
            'Wiraswasta' => ['C2', 'D', 'E', 'F', 'G'],
            'Melanjutkan Studi' => ['C3', 'D', 'E', 'F', 'G'],
            'Belum Bekerja' => ['C4', 'D', 'E', 'F', 'G']
        ];

        return in_array($section, $allowedPaths[$bAnswer] ?? []);
    }

    /**
     * Auto isi data pengguna di section A.
     */
    private function autoSaveUserData($user, $questions): void
    {
        foreach ($questions as $q) {
            $value = match($q->code) {
                'A1' => $user->name,
                'A2' => $user->nim,
                'A4' => $user->jurusan,
                'A5' => $user->graduation_year,
                'A7' => $user->email,
                default => null
            };

            if ($value) {
                TracerQuestionAnswer::firstOrCreate(
                    ['user_id' => $user->user_id, 'question_id' => $q->question_id],
                    ['answer_text' => $value, 'section' => 'A']
                );
            }
        }
    }

    /**
     * 🚨 PERBAIKAN: Hitung progres yang akurat
     */
    private function calculateProgress($user, array $activeSections): array
    {
        $progress = [];
        $totalQuestions = 0;
        $answeredQuestions = 0;

        foreach ($activeSections as $section) {
            $sectionQuestions = TracerQuestion::where('section', $section)->count();
            $sectionAnswers = TracerQuestionAnswer::where('user_id', $user->user_id)
                ->where('section', $section)
                ->count();
            
            $totalQuestions += $sectionQuestions;
            $answeredQuestions += $sectionAnswers;
            
            // Progress per section dalam persentase
            $progress[$section] = $sectionQuestions > 0 
                ? round(($sectionAnswers / $sectionQuestions) * 100) 
                : 0;
        }

        $overallProgress = $totalQuestions > 0 
            ? round(($answeredQuestions / $totalQuestions) * 100) 
            : 0;

        return [
            'progress' => $progress,    // Progress per section (%)
            'done'     => $answeredQuestions, // Total jawaban yang sudah diisi
            'total'    => $totalQuestions,    // Total pertanyaan di active sections
            'pct'      => $overallProgress    // Progress overall (%)
        ];
    }

    /**
     * Tentukan section aktif sesuai jawaban di B.
     */
    private function getActiveSections(?string $selectedB): array
    {
        return match ($selectedB) {
            'Bekerja' => ['A','B','C1','D','E','F','G'],
            'Wiraswasta' => ['A','B','C2','D','E','F','G'],
            'Melanjutkan Studi' => ['A','B','C3','D','E','F','G'],
            'Belum Bekerja' => ['A','B','C4','D','E','F','G'],
            default => ['A','B'] // Hanya A dan B jika belum pilih
        };
    }

    /**
     * Tentukan section berikutnya berdasarkan urutan.
     */
    private function getNextSection(string $section, Request $request): string
    {
        return match ($section) {
            'A' => 'B',
            'B' => $this->getNextSectionFromB($request),
            'C1', 'C2', 'C3', 'C4' => 'D',
            'D' => 'E',
            'E' => 'F',
            'F' => 'G',
            'G' => 'thank-you',
            default => 'A'
        };
    }

    /**
     * Tentukan section setelah B berdasarkan jawaban pengguna.
     */
    private function getNextSectionFromB(Request $request): string
    {
        $bQuestion = TracerQuestion::where('section', 'B')->first();
        
        if (!$bQuestion) {
            Log::error('Tidak ditemukan pertanyaan untuk section B');
            return 'C1'; // Fallback
        }

        $answerKey = 'question_' . $bQuestion->question_id;
        $selectedAnswer = $request->input($answerKey);

        Log::debug("B Answer: {$selectedAnswer}");

        return match ($selectedAnswer) {
            'Bekerja' => 'C1',
            'Wiraswasta' => 'C2',
            'Melanjutkan Studi' => 'C3',
            'Belum Bekerja' => 'C4',
            default => 'C1' // Fallback
        };
    }

    /**
     * Halaman terima kasih.
     */
    public function thankYou(): View
    {
        return view('User.Tracer.thankyou');
    }

    /**
     * Redirect jika section tidak valid.
     */
    public function handleInvalidSection(): RedirectResponse
    {
        return redirect()->route('user.section', ['section' => 'A'])
            ->with('error', 'Section tidak valid. Mulai dari section A.');
    }

    /**
     * Halaman pengaturan tracer di admin.
     */
    public function edit(string $id): View
    {
        $set = TracerSetting::firstOrCreate(['id' => 1]);
        return view('Admin.Tracer.edit', compact('set'));
    }

    /**
     * Simpan pembaruan jadwal tracer di admin.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'open_at'  => 'required|date',
            'close_at' => 'required|date|after:open_at',
            'is_open'  => 'boolean'
        ]);

        TracerSetting::updateOrCreate(['id'=>1], [
            'open_at'  => $request->open_at,
            'close_at' => $request->close_at,
            'is_open'  => $request->boolean('is_open')
        ]);

        return back()->with('success','Jadwal tracer diperbarui.');
    }

    /**
     * Kosong, disiapkan untuk fitur hapus jika dibutuhkan.
     */
    public function view()
    {
        // Ambil data setting tracer
    $setting = TracerSetting::first();
    $now = now();
    
    // Cek apakah tracer sedang dibuka (tapi tidak digunakan di landing)
    $open = $setting && $setting->is_open && $now->between($setting->open_at, $setting->close_at);
    
    // Ambil section untuk keperluan lain (jika diperlukan)
    $section = TracerQuestion::where('section')
        ->orderBy('code')
        ->get();
    
    return view('User.Tracer.form', compact('section', 'setting', 'now', 'open'));
    }

    /**
     * Tampilkan halaman tracer untuk publik (tanpa login).
     */
    public function publicView()
    {
        // Ambil data setting tracer
        $setting = TracerSetting::first();
        $now = now();
        
        // Cek apakah tracer sedang dibuka
        $open = $setting && $setting->is_open && $now->between($setting->open_at, $setting->close_at);
        
        // Ambil section untuk keperluan lain (jika diperlukan)
        $section = TracerQuestion::where('section')
            ->orderBy('code')
            ->get();
        
        return view('User.Tracer.form', compact('section', 'setting', 'now', 'open'));
    }
}