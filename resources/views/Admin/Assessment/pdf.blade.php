<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Assessment #{{ $assessment->assessment_id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 1.5pt solid #333; padding-bottom: 8px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .table th, .table td { border: 0.5pt solid #999; padding: 4pt; text-align: center; }
        .table th { background-color: #f5f5f5; font-weight: bold; }
        .question-text { text-align: left; font-size: 9px; padding-left: 8px !important; }
            .level-badge { 
            display: flex; 
                align-items: center; 
                justify-content: center;
                width: 18pt; 
                height: 18pt; 
                border-radius: 50%; 
                font-size: 8px; 
                font-weight: bold;
            }
        .level-1 { background-color: #fff3cd; color: #856404; }
        .level-2 { background-color: #d1ecf1; color: #0c5460; }
        .level-3 { background-color: #d4edda; color: #155724; }
        .approved { color: #155724; }
        .rejected { color: #721c24; }
        .competency-cell { 
            font-size: 9px; 
            font-weight: bold; 
            text-align: center;
            background-color: #f8f9fa;
        }
        .summary-section { 
            margin-top: 15px; 
            padding: 10px; 
            border: 0.5pt solid #333;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0; font-size: 14px;">HASIL ASSESSMENT KOMPETENSI</h2>
        <p style="margin: 3pt 0; font-size: 11px;">
            <strong>Mahasiswa:</strong> {{ $assessment->user->name }} | 
            <strong>Tanggal:</strong> {{ $assessment->created_at->format('d M Y') }}
        </p>
    </div>

    @php
        // Mapping kompetensi
        $competencyMapping = [
            1 => 'A. Integrity', 2 => 'A. Integrity', 3 => 'A. Integrity',
            4 => 'B. Communication', 5 => 'B. Communication', 6 => 'B. Communication',
            7 => 'C. Innovation & Creativity', 8 => 'C. Innovation & Creativity', 9 => 'C. Innovation & Creativity',
            10 => 'D. Teamwork', 11 => 'D. Teamwork', 12 => 'D. Teamwork',
            13 => 'E. Customer Orientation', 14 => 'E. Customer Orientation', 15 => 'E. Customer Orientation',
            16 => 'F. Leadership', 17 => 'F. Leadership', 18 => 'F. Leadership',
            19 => 'G. Business Acumen', 20 => 'G. Business Acumen', 21 => 'G. Business Acumen',
            22 => 'H. Problem Solving & Decision Making', 23 => 'H. Problem Solving & Decision Making', 24 => 'H. Problem Solving & Decision Making',
            25 => 'I. Achievement Orientation', 26 => 'I. Achievement Orientation', 27 => 'I. Achievement Orientation',
            28 => 'J. Strategic Thinking', 29 => 'J. Strategic Thinking', 30 => 'J. Strategic Thinking'
        ];
        
        // Hitung skor per kompetensi
        $competencyScores = [];
        foreach ($competencyMapping as $questionId => $competency) {
            if (!isset($competencyScores[$competency])) {
                $competencyScores[$competency] = ['total' => 0, 'score' => 0];
            }
            $competencyScores[$competency]['total']++;
            
            // Cari result untuk question ini
            foreach ($results as $key => $result) {
                if (isset($result['question']) && $result['question']->question_id == $questionId) {
                    if (isset($result['result']) && $result['result']) {
                        $competencyScores[$competency]['score']++;
                    }
                    break;
                }
            }
        }
    @endphp

    {{-- Tabel utama dengan semua pertanyaan --}}
    <table class="table">
        <thead>
            <tr>
                <th style="width: 25pt; text-align: center;">No</th>
                <th style="width: 30pt; text-align: center;">Level</th>
                <th style="width: 100pt; text-align: center;">Kompetensi</th>
                <th style="text-align: center;">Pertanyaan</th>
                <th style="width: 35pt; text-align: center;">Dosen</th>
                @if($assessment->isMagang())
                <th style="width: 35pt; text-align: center;">Mentor</th>
                @endif
                <th style="width: 45pt; text-align: center;">Diri Sendiri</th>
                <th style="width: 35pt; text-align: center;">Hasil</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $index => $result)
            @php
                $questionId = $index + 1;
                $levelNumber = ($questionId - 1) % 3 + 1; // 1,2,3,1,2,3,...
                $competency = $competencyMapping[$questionId] ?? '-';
            @endphp
            
            <tr>
                {{-- No --}}
                <td>{{ $questionId }}</td>
                
                {{-- Level --}}
                <td>
                    <div class=" level-{{ $levelNumber }}">
                        Llv {{ $levelNumber }}
                    </div>
                </td>
                
                {{-- Kompetensi --}}
                <td class="competency-cell">
                    {{ $competency }}
                </td>
                
                {{-- Pertanyaan --}}
                <td class="question-text">
                    @if(isset($result['question']))
                        {{ $result['question']->teks }}
                    @else
                        Pertanyaan #{{ $questionId }}
                    @endif
                </td>
                
                {{-- Dosen --}}
                <td>
                    @if(isset($result['dosen']))
                        {{ $result['dosen']->answer ? '✓' : '✗' }}
                    @else
                        -
                    @endif
                </td>
                
                {{-- Mentor --}}
                @if($assessment->isMagang())
                <td>
                    @if(isset($result['mentor']))
                        {{ $result['mentor']->answer ? '✓' : '✗' }}
                    @else
                        -
                    @endif
                </td>
                @endif
                
                {{-- Diri Sendiri --}}
                <td>
                    @if(isset($result['diri_sendiri']))
                        {{ $result['diri_sendiri']->answer ? '✓' : '✗' }}
                    @else
                        -
                    @endif
                </td>
                
                {{-- Hasil --}}
                <td class="{{ isset($result['result']) && $result['result'] ? 'approved' : 'rejected' }}">
                    @if(isset($result['result']))
                        {{ $result['result'] ? 'Lulus' : 'Tidak' }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Ringkasan Per Kompetensi --}}
    <div class="summary-section">
        <h3 style="text-align: center; margin: 0 0 10px 0; font-size: 11px;">RINGKASAN PER KOMPETENSI</h3>
        <table style="width: 100%; border-collapse: collapse; font-size: 9px;">
            <thead>
                <tr>
                    <th style="border: 0.5pt solid #999; padding: 4pt; background: #e9ecef;">Kompetensi</th>
                    <th style="border: 0.5pt solid #999; padding: 4pt; background: #e9ecef;">Total Pertanyaan</th>
                    <th style="border: 0.5pt solid #999; padding: 4pt; background: #e9ecef;">Skor</th>
                    <th style="border: 0.5pt solid #999; padding: 4pt; background: #e9ecef;">Persentase</th>
                    <th style="border: 0.5pt solid #999; padding: 4pt; background: #e9ecef;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($competencyScores as $competencyName => $scoreData)
                @php
                    $percentage = $scoreData['total'] > 0 ? round(($scoreData['score'] / $scoreData['total']) * 100, 1) : 0;
                @endphp
                <tr>
                    <td style="border: 0.5pt solid #999; padding: 4pt;">{{ $competencyName }}</td>
                    <td style="border: 0.5pt solid #999; padding: 4pt; text-align: center;">{{ $scoreData['total'] }}</td>
                    <td style="border: 0.5pt solid #999; padding: 4pt; text-align: center;">{{ $scoreData['score'] }}/{{ $scoreData['total'] }}</td>
                    <td style="border: 0.5pt solid #999; padding: 4pt; text-align: center;">{{ $percentage }}%</td>
                    <td style="border: 0.5pt solid #999; padding: 4pt; text-align: center;">
                        @if($percentage >= 100)
                            <span style="color: #155724;">● Kompeten</span>
                        @elseif($percentage >= 67)
                            <span style="color: #856404;">● Cukup</span>
                        @else
                            <span style="color: #721c24;">● Perlu Peningkatan</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                
                {{-- Total --}}
                @php
                    $totalQuestions = 0;
                    $totalScore = 0;
                    foreach ($competencyScores as $scoreData) {
                        $totalQuestions += $scoreData['total'];
                        $totalScore += $scoreData['score'];
                    }
                    $overallPercentage = $totalQuestions > 0 ? round(($totalScore / $totalQuestions) * 100, 1) : 0;
                @endphp
                <tr style="font-weight: bold; background-color: #e9ecef;">
                    <td style="border: 0.5pt solid #999; padding: 4pt;">TOTAL</td>
                    <td style="border: 0.5pt solid #999; padding: 4pt; text-align: center;">{{ $totalQuestions }}</td>
                    <td style="border: 0.5pt solid #999; padding: 4pt; text-align: center;">{{ $totalScore }}/{{ $totalQuestions }}</td>
                    <td style="border: 0.5pt solid #999; padding: 4pt; text-align: center;">{{ $overallPercentage }}%</td>
                    <td style="border: 0.5pt solid #999; padding: 4pt; text-align: center;">
                        @if($overallPercentage >= 70)
                            <span style="color: #155724;">● KOMPETEN</span>
                        @elseif($overallPercentage >= 50)
                            <span style="color: #856404;">● CUKUP</span>
                        @else
                            <span style="color: #721c24;">● PERLU PENINGKATAN</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 15px; font-size: 8px; text-align: center; color: #666;">
        Dokumen ini dicetak pada {{ now()->format('d M Y H:i') }} dari Sistem Assessment CCDC TSU
    </div>
</body>
</html>