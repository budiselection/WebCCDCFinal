<?php

namespace App\Helpers;

class TracerHelper
{
    public static function getNextSection($status)
    {
        $sectionMap = [
            'bekerja_penuh_waktu' => 'C1',
            'wirausaha' => 'C2',
            'studi_lanjut' => 'C3',
            'belum_bekerja' => 'C4',
            'bekerja_sambil_studi' => 'C1' // Untuk multi-section
        ];
        
        return $sectionMap[$status] ?? 'C1';
    }

    public static function getSectionTitle($section)
    {
        $titles = [
            'A' => 'IDENTITAS & KONDISI AWAL',
            'B' => 'STATUS SAAT INI',
            'C1' => 'RINCIAN PEKERJAAN PENUH-WAKTU',
            'C2' => 'WIRAUSAHA',
            'C3' => 'STUDI LANJUT',
            'C4' => 'BELUM BEKERJA / MENCARI KERJA',
            'D' => 'EVALUASI KUALITAS PENDIDIKAN',
            'E' => 'JEJARING & KONTAK LEBIH LANJUT',
            'F' => 'KUESIONER TAMBAHAN',
            'G' => 'PENUTUP & KONFIRMASI'
        ];
        
        return $titles[$section] ?? $section;
    }

    public static function getStatusOptions()
    {
        return [
            'bekerja_penuh_waktu' => 'Bekerja penuh-waktu',
            'wirausaha' => 'Wirausaha',
            'studi_lanjut' => 'Studi lanjut',
            'belum_bekerja' => 'Belum bekerja / sedang mencari kerja',
            'bekerja_sambil_studi' => 'Bekerja sambil studi lanjut / wirausaha'
        ];
    }
}