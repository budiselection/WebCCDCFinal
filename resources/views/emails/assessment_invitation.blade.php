<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Undangan Penilaian Assessment</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4F46E5; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; }
        .button { display: inline-block; background: #4F46E5; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Undangan Penilaian Assessment</h1>
        </div>
        
        <div class="content">
            <p>Kepada Yth. <strong>{{ $assessmentAssessor->assessor->nama }}</strong>,</p>
            
            <p>Anda diundang untuk memberikan penilaian terhadap mahasiswa:</p>
            
            <div style="background: white; padding: 15px; border-left: 4px solid #4F46E5; margin: 15px 0;">
                <h3 style="margin: 0; color: #4F46E5;">{{ $assessment->user->name }}</h3>
                <p style="margin: 5px 0 0 0;">Status Magang: {{ $assessment->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}</p>
                <p style="margin: 5px 0 0 0;">ID Assessment: #{{ $assessment->assessment_id }}</p>
            </div>

            <p>Silakan klik tombol di bawah ini untuk mengisi form penilaian:</p>
            
            <div style="text-align: center; margin: 25px 0;">
                <a href="{{ $assessmentLink }}" class="button">
                    Isi Form Penilaian
                </a>
            </div>

            <div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <h4 style="margin: 0 0 10px 0; color: #856404;">📋 Petunjuk:</h4>
                <ul style="margin: 0; padding-left: 20px;">
                    <li>Link ini bersifat pribadi dan rahasia</li>
                    <li>Form hanya dapat diisi satu kali</li>
                    <li>Penilaian bersifat anonim dan objektif</li>
                    <li>Durasi pengisian: ±10-15 menit</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim secara otomatis dari Sistem Assessment.<br>
            Jangan balas email ini.</p>
        </div>
    </div>
</body>
</html>