<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MiniBootcampEvent;
use App\Models\User;
use App\Models\EventRegistration;


class EventController extends Controller
{
    /**
     * List events for admin
     */
    public function index(Request $request)
    {
        $query = MiniBootcampEvent::query();
        
        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }
        
        // Filter status published
        if ($request->filled('status')) {
            $query->where('is_published', $request->status);
        }
        
        // Filter online/offline
        if ($request->filled('type')) {
            $query->where('is_online', $request->type);
        }
        
        $events = $query->withCount('registrations')->orderBy('event_id', 'DESC')->paginate(10)->withQueryString();
        
        return view('Admin.Event.index', compact('events'));
    }
    
    /**
     * Show create event form
     */
    public function create()
    {
        return view('Admin.Event.create');
    }
    
    /**
     * Store new event
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:150',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'kuota' => 'required|integer|min:1',
            'is_online' => 'required|in:0,1',
            'is_published' => 'required|in:0,1',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        // Upload foto
        $filename = null;
        if ($request->hasFile('foto')) {
            $filename = time() . '_' . uniqid() . '.' . $request->foto->getClientOriginalExtension();
            $request->foto->move(public_path('jobs'), $filename);
        }
        
        MiniBootcampEvent::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
            'kuota' => $request->kuota,
            'is_online' => $request->is_online,
            'is_published' => $request->is_published,
            'foto_path' => $filename,
        ]);
        
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil ditambahkan');
    }
    
    /**
     * Show edit event form
     */
    public function edit($id)
    {
        $event = MiniBootcampEvent::findOrFail($id);
        return view('Admin.Event.edit', compact('event'));
    }
    
    /**
     * Update event
     */
    public function update(Request $request, $id)
    {
        $event = MiniBootcampEvent::findOrFail($id);
        
        $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:150',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'kuota' => 'required|integer|min:1',
            'is_online' => 'required|in:0,1',
            'is_published' => 'required|in:0,1',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        // Upload foto baru
        $filename = $event->foto_path;
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($event->foto_path && file_exists(public_path('jobs/' . $event->foto_path))) {
                unlink(public_path('jobs/' . $event->foto_path));
            }
            
            $filename = time() . '_' . uniqid() . '.' . $request->foto->getClientOriginalExtension();
            $request->foto->move(public_path('jobs'), $filename);
        }
        
        $event->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
            'kuota' => $request->kuota,
            'is_online' => $request->is_online,
            'is_published' => $request->is_published,
            'foto_path' => $filename,
        ]);
        
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui');
    }
    
    /**
     * Delete event
     */
    public function destroy($id)
    {
        $event = MiniBootcampEvent::findOrFail($id);
        
        // Hapus foto
        if ($event->foto_path && file_exists(public_path('jobs/' . $event->foto_path))) {
            unlink(public_path('jobs/' . $event->foto_path));
        }
        
        $event->delete();
        
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus');
    }
    
    /**
     * Show event participants
     */
    public function participants($eventId)
{
    $event = MiniBootcampEvent::findOrFail($eventId);
    
    // PAKAI ELOQUENT RELATION (dari model yang sudah dibuat)
    $participants = EventRegistration::with('user')
        ->where('event_id', $eventId)
        ->orderBy('created_at', 'DESC')
        ->get();
    
    return view('Admin.Event.participants', compact('event', 'participants'));
}
    
    /**
     * Update participant status
     */
    public function updateParticipant(Request $request, $eventId, $regId)
    {
        $registration = EventRegistration::where('event_id', $eventId)
            ->where('reg_id', $regId)
            ->firstOrFail();
        
        $request->validate([
            'status' => 'required|in:registered,attended,cancelled'
        ]);
        
        $registration->update([
            'status' => $request->status
        ]);
        
        return redirect()->back()->with('success', 'Status peserta berhasil diubah');
    }
    
    /**
     * Delete participant
     */
    public function deleteParticipant($eventId, $regId)
    {
        $registration = EventRegistration::where('event_id', $eventId)
            ->where('reg_id', $regId)
            ->firstOrFail();
        
        $registration->delete();
        
        return redirect()->back()->with('success', 'Peserta berhasil dihapus');
    }
   
}