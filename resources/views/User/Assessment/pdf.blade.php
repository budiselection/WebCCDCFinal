<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Assessment #{{ $assessment->assessment_id }}</title>
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            line-height: 1.5;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 2px solid #333; 
            padding-bottom: 15px;
        }
        .header h1 { 
            margin: 0; 
            color: #1a56db; 
            font-size: 24px;
        }
        .header p { 
            margin: 5px 0 0 0; 
            color: #666;
        }
        .info-grid { 
            display: grid; 
            grid-template-columns: repeat(2, 1fr); 
            gap: 15px; 
            margin-bottom: 25px;
        }
        .info-box { 
            border: 1px solid #ddd; 
            padding: 10px; 
            border-radius: 5px;
        }
        .info-label { 
            font-weight: bold; 
            color: #555; 
            font-size: 11px;
        }
        .info-value { 
            font-size: 13px; 
            margin-top: 5px;
        }
        .competency-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
        }
        .competency-table th { 
            background-color: #f8fafc; 
            border: 1px solid #ddd; 
            padding: 10px; 
            text-align: left;
            font-weight: bold;
        }
        .competency-table td { 
            border: 1px solid #ddd; 
            padding: 10px;
        }
        .level-3 { background-color: #d1fae5; color: #065f46; }
        .level-2 { background-color: #dbeafe; color: #1e40af; }
        .level-1 { background-color: #fef3c7; color: #92400e; }
        .level-0 { background-color: #fee2e2; color: #991b1b; }
        .progress-bar { 
            height: 8px; 
            background-color: #e5e7eb; 
            border-radius: 4px; 
            overflow: hidden;
            margin: 5px 0;
        }
        .progress-fill { 
            height: 100%; 
            border-radius: 4px;
        }
        .summary { 
            margin-top: 25px; 
            padding: 15px; 
            background-color: #f8fafc; 
            border-radius: 5px;
            border-left: 4px solid #1a56db;
        }
        .footer { 
            margin-top: 40px; 
            font-size: 10px; 
            text-align: center; 
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>HASIL ASSESSMENT KOMPETENSI</h1>
        <p>Sistem Assessment CCDC TSU</p>
    </div>

    {{-- Student & Assessment Info --}}
    <div class="info-grid">
        <div class="info-box">
            <div class="info-label">MAHASISWA</div>
            <div class="info-value">{{ $assessment->user->name }}</div>
        </div>
        <div class="info-box">
            <div class="info-label">NIM</div>
            <div class="info-value">{{ $assessment->user->nim ?? '-' }}</div>
        </div>
        <div class="info-box">
            <div class="info-label">STATUS MAGANG</div>
            <div class="info-value">{{ $assessment->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}</div>
        </div>
        <div class="info-box">
            <div class="info-label">TANGGAL ASSESSMENT</div>
            <div class="info-value">{{ $assessment->created_at->format('d F Y') }}</div>
        </div>
        <div class="info-box">
            <div class="info-label">ID ASSESSMENT</div>
            <div class="info-value">#{{ $assessment->assessment_id }}</div>
        </div>
        <div class="info-box">
            <div class="info-label">STATUS</div>
            <div class="info-value">
                @if($assessment->status == 'completed')
                    Selesai
                @elseif($assessment->status == 'in_review')
                    Dalam Review
                @else
                    Draft
                @endif
            </div>
        </div>
    </div>

    {{-- Summary Statistics --}}
    <div class="summary">
        <h3 style="margin: 0 0 10px 0; color: #1a56db;">📊 RINGKASAN HASIL</h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
            <div>
                <div style="font-size: 11px; color: #666;">Total Kompetensi</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalCompetencies }}</div>
            </div>
            <div>
                <div style="font-size: 11px; color: #666;">Level 3 Dicapai</div>
                <div style="font-size: 20px; font-weight: bold; color: #065f46;">{{ $totalLevel3 }}</div>
            </div>
            <div>
                <div style="font-size: 11px; color: #666;">Persentase Maksimal</div>
                <div style="font-size: 20px; font-weight: bold; color: #1a56db;">{{ $percentage }}%</div>
            </div>
        </div>
    </div>

    {{-- Competency Results --}}
    <h3 style="margin: 25px 0 15px 0; color: #1a56db;">📋 DETAIL LEVEL KOMPETENSI</h3>
    <table class="competency-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="45%">Kompetensi</th>
                <th width="15%">Level Dicapai</th>
                <th width="35%">Progress</th>
            </tr>
        </thead>
        <tbody>
            @foreach($competencyResults as $index => $result)
            @php
                $levelClass = 'level-' . $result['achieved_level'];
                $levelText = [
                    0 => 'Belum Dasar',
                    1 => 'Level 1',
                    2 => 'Level 2', 
                    3 => 'Level 3'
                ];
                $levelColors = [
                    0 => '#ef4444',
                    1 => '#f59e0b',
                    2 => '#3b82f6',
                    3 => '#10b981'
                ];
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $result['competency'] }}</strong></td>
                <td>
                    <span class="badge {{ $levelClass }}" style="background-color: {{ $levelColors[$result['achieved_level']] }}20; color: {{ $levelColors[$result['achieved_level']] }};">
                        {{ $levelText[$result['achieved_level']] }}
                    </span>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="flex: 1;">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ ($result['achieved_level'] / 3) * 100 }}%; background-color: {{ $levelColors[$result['achieved_level']] }};"></div>
                            </div>
                        </div>
                        <div style="font-weight: bold; color: {{ $levelColors[$result['achieved_level']] }};">
                            {{ round(($result['achieved_level'] / 3) * 100, 0) }}%
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Legend --}}
    <div style="margin-top: 25px; padding: 10px; background-color: #f8fafc; border-radius: 5px; font-size: 10px;">
        <div style="display: flex; gap: 20px; justify-content: center;">
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 10px; height: 10px; background-color: #10b981; border-radius: 2px;"></div>
                <span>Level 3 </span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 10px; height: 10px; background-color: #3b82f6; border-radius: 2px;"></div>
                <span>Level 2</span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 10px; height: 10px; background-color: #f59e0b; border-radius: 2px;"></div>
                <span>Level 1 </span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 10px; height: 10px; background-color: #ef4444; border-radius: 2px;"></div>
                <span>Belum Dasar</span>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari Sistem Assessment CCDC TSU</p>
        <p>Tanggal cetak: {{ now()->format('d F Y H:i') }}</p>
        <p style="font-style: italic;">* Hasil assessment ini bersifat rahasia dan hanya untuk keperluan akademik</p>
    </div>
</body>
</html>