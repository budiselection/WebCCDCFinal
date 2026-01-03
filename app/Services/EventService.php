<?php

namespace App\Services;

use App\Models\MinibootcampEvent;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventService
{
    public function registerUser(int $eventId, int $userId)
    {
        return DB::transaction(function () use ($eventId, $userId) {
            $event = MinibootcampEvent::findOrFail($eventId);

            // hitung peserta sekarang
            $currentCount = $event->registrations()->count();

            if ($currentCount >= $event->kuota) {
                throw new \Exception("Kuota event sudah penuh.");
            }

            // cek duplikat
            $exists = EventRegistration::where('user_id', $userId)
                ->where('event_id', $eventId)
                ->exists();

            if ($exists) {
                throw new \Exception("Anda sudah terdaftar di event ini.");
            }

            return EventRegistration::create([
                'user_id'  => $userId,
                'event_id' => $eventId,
                'status'   => 'registered',
            ]);
        });
    }

    public function markAttendance(EventRegistration $registration)
    {
        $registration->update(['status' => 'attended']);
    }

    public function generateCertificate(EventRegistration $registration)
    {
        if ($registration->status !== 'attended') {
            throw new \Exception("Sertifikat hanya bisa diunduh jika sudah hadir.");
        }

        // logika generate sertifikat (pakai dompdf atau snappy)
        $path = "certificates/{$registration->reg_id}.pdf";
        // ... generate PDF ...

        $registration->update(['certificate_path' => $path]);

        return $path;
    }
}