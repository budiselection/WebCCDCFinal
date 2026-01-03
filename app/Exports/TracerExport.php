<?php

namespace App\Exports;

use App\Models\TracerQuestion;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TracerExport implements FromCollection, WithHeadings, WithMapping
{
    private $questions;
    private $questionIds;

    public function __construct()
    {
        // Ambil semua pertanyaan, urutkan sesuai kode
        $this->questions = TracerQuestion::orderBy('question')->get();
        $this->questionIds = $this->questions->pluck('question_id')->toArray();
    }

    /**
     * Satu baris = satu alumni
     */
    public function collection()
    {
        return User::with(['tracerAnswers' => fn($q) => $q->whereIn('question_id', $this->questionIds)])
                   ->has('tracerAnswers') // hanya yang sudah mengisi
                   ->get();
    }

    /**
     * Header: NIM, Nama, lalu daftar pertanyaan (gunakan code sebagai judul kolom)
     */
    public function headings(): array
    {
        $header = ['NIM', 'Nama'];
        foreach ($this->questions as $q) {
          $header[] = $q->question;    // atau $q->question (kalau ingin full teks)
        }
        return $header;
    }

    /**
     * Isi baris: NIM, Nama, lalu jawaban per pertanyaan (sesuai urutan heading)
     */
    public function map($user): array
    {
        $row = [
            $user->nim ?? '',
            $user->name ?? '',
        ];

        // Buat map jawaban [question_id => answer_text]
        $answers = $user->tracerAnswers->keyBy('question_id');

        // Isi kolom sesuai urutan heading
        foreach ($this->questionIds as $id) {
            $row[] = $answers->get($id)?->answer_text ?? '';
        }

        return $row;
    }
}