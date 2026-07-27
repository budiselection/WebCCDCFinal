<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    // Menampilkan semua berita
    public function index(Request $request)
    {
        $query = News::query();
        
        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        // Filter status published
        if ($request->filled('status')) {
            $query->where('is_published', $request->status);
        }
        
        $news = $query->latest()->paginate(10)->withQueryString();
        
        return view('Admin.News.index', compact('news'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('Admin.News.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
        'title'        => 'required|string|max:255',
        'category'     => 'required|string|max:100',
        'content'      => 'required|string',
        'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'is_published' => 'nullable|boolean',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('news', 'public');
    }

    $adminId = Auth::guard('admin')->user()->admin_id;

   News::create([
    'title'        => $request->input('title'),
    'category'     => $request->input('category'),
    'content'      => $request->input('content'),
    'image_path'   => $imagePath,
    'is_published' => $request->boolean('is_published'),
    'created_by'   => auth('admin')->id(), // ambil admin login
]);

    return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(News $news)
    {
        return view('Admin.News.edit', compact('news'));
    }

    // Update berita
   public function update(Request $request, News $news)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'category' => 'required|string|max:100',
        'content' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = [
        'title' => $request->title,
        'category' => $request->category,
        'content' => $request->content,
        'is_published' => $request->has('is_published') ? 1 : 0,
    ];

    if ($request->hasFile('image')) {
        if ($news->image_path) {
            Storage::disk('public')->delete($news->image_path);
        }
        $data['image_path'] = $request->file('image')->store('news', 'public');
    }

    if ($request->has('remove_image')) {
        if ($news->image_path) {
            Storage::disk('public')->delete($news->image_path);
        }
        $data['image_path'] = null;
    }

    $news->update($data);

    return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui');
}
    public function destroy(News $news)
{
    if ($news->image_path) {
        Storage::disk('public')->delete($news->image_path);
    }
    
    $news->delete();
    return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus');
}
}