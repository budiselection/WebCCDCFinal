<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class InformationController extends Controller
{
    /**
     * Menampilkan halaman about me
     */
    public function indexAbout()
    {
        try {
            $aboutMe = Banner::typeAboutMe()
                            ->active()
                            ->with('admin')
                            ->firstOrNew(['type' => Banner::TYPE_ABOUT_ME]);

            if (!$aboutMe->exists) {
                $aboutMe->fill([
                    'banner_id'   => 0,
                    'title'       => 'Tentang Kami - CCDC',
                    'teks'        => '<p>CCDC adalah pusat inovasi ...</p>',
                    'image_path'  => null,
                ]);
            }

            $relatedContent = Banner::where('type', '!=', Banner::TYPE_ABOUT_ME)
                                    ->active()
                                    ->with('admin')
                                    ->inRandomOrder()
                                    ->limit(3)
                                    ->get();

            return view('Admin.Information.aboutMe', compact('aboutMe', 'relatedContent'));

        } catch (\Exception $e) {
            Log::error('Error in indexAbout: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data About Me.');
        }
    }

    /**
     * Menampilkan form edit about me
     */
    public function editAbout()
    {
        try {
            $aboutMe = Banner::typeAboutMe()->firstOrNew(['type' => Banner::TYPE_ABOUT_ME]);
            return view('Admin.Information.aboutMeUpdate', compact('aboutMe'));

        } catch (\Exception $e) {
            Log::error('Error in editAbout: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat form edit.');
        }
    }

    /**
     * Update data about me
     */
    public function updateAbout(Request $request)
    {
        try {
            $request->validate([
                'title'     => 'required|string|max:150',
                'teks'      => 'required|string',
                'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'is_active' => 'boolean',
                'link_url'  => 'nullable|url',
            ]);

            if (!Auth::check()) {
                return back()->with('error', 'Anda harus login untuk memperbarui data.');
            }

            $aboutMe = Banner::typeAboutMe()->firstOrNew(['type' => Banner::TYPE_ABOUT_ME]);

            $data = $request->only(['title', 'teks', 'link_url']);
            $data['is_active'] = $request->boolean('is_active', true);
            $data['type'] = Banner::TYPE_ABOUT_ME;
            $data['created_by'] = Auth::id();

            if ($request->hasFile('image')) {
                if ($aboutMe->image_path && Storage::disk('public')->exists($aboutMe->image_path)) {
                    Storage::disk('public')->delete($aboutMe->image_path);
                }
                $data['image_path'] = $request->file('image')->store('banners', 'public');
            }

            $aboutMe->fill($data)->save();

            return redirect()->route('admin.about-me.edit')
                             ->with('success', 'Data About Me berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('Error in updateAbout: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui data.');
        }
    }

   /**
     * Partner 
     */
    public function indexPartner()
    {
        $partners = Banner::where('type', 'partner')
                          ->with('admin')
                          ->latest()
                          ->paginate(15);
        return view('Admin.Information.Partner.index', compact('partners'));
    }

    public function createPartner()
    {
        return view('Admin.Information.Partner.create');
    }

    public function storePartner(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:150',
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url'  => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $path = $request->file('image')->store('banners', 'public');

        $partnerData = [
            'type'        => 'partner',
            'title'       => $request->title,
            'image_path'  => $path,
            'link_url'    => $request->link_url,
            'is_active'   => $request->boolean('is_active', 1),
        ];

        // Tambahkan created_by hanya jika ada user yang login
        if (Auth::check()) {
            $partnerData['created_by'] = Auth::id();
        }

        Banner::create($partnerData);

        return redirect()->route('admin.partners.index')
                         ->with('success', 'Partner berhasil ditambahkan.');
    }

    public function editPartner($id)
    {
        $partner = Banner::where('type', 'partner')->findOrFail($id);
        return view('Admin.Information.Partner.edit', compact('partner'));
    }

    public function updatePartner(Request $request, $id)
    {
        $partner = Banner::where('type', 'partner')->findOrFail($id);

        $request->validate([
            'title'     => 'required|string|max:150',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url'  => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $data = [
            'title' => $request->title,
            'link_url' => $request->link_url,
            'is_active' => $request->boolean('is_active', 1),
        ];

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($partner->image_path && Storage::exists('public/' . $partner->image_path)) {
                Storage::delete('public/' . $partner->image_path);
            }
            
            // Upload gambar baru
            $data['image_path'] = $request->file('image')->store('banners', 'public');
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')
                         ->with('success', 'Partner berhasil diperbarui.');
    }

    public function destroyPartner($id)
    {
        $partner = Banner::where('type', 'partner')->findOrFail($id);
        
        // Hapus gambar dari storage jika ada
        if ($partner->image_path && Storage::exists('public/' . $partner->image_path)) {
            Storage::delete('public/' . $partner->image_path);
        }
        
        $partner->delete();

        return redirect()->route('admin.partners.index')
                         ->with('success', 'Partner berhasil dihapus.');
    }

    /**
     * Toggle status aktif partner
     */
    public function toggleStatusPartner($id)
    {
        $partner = Banner::where('type', 'partner')->findOrFail($id);
        $partner->update([
            'is_active' => !$partner->is_active
        ]);

        return back()->with('success', 'Status partner berhasil diubah!');
    }
    /**
     * Banner Utama Management
     */
    public function indexBanner()
    {
        try {
            $banners = Banner::typeBanner()
                            ->with('admin')
                            ->latest()
                            ->get();
            return view('Admin.Information.Banners.index', compact('banners'));

        } catch (\Exception $e) {
            Log::error('Error in indexBanner: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data banner.');
        }
    }

    public function createBanner()
    {
        return view('Admin.Information.Banners.create');
    }

    public function storeBanner(Request $request)
    {
         $request->validate([
            'title'     => 'required|string|max:150',
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url'  => 'nullable|url',
            'is_active' => 'boolean',
        ]);
        try {

        $path = $request->file('image')->store('banners', 'public');

        $partnerData = [
            'type'        => 'banner',
            'title'       => $request->title,
            'image_path'  => $path,
            'link_url'    => $request->link_url,
            'is_active'   => $request->boolean('is_active', 1),
        ];

        if (Auth::check()) {
            $partnerData['created_by'] = Auth::id();
        }

        Banner::create($partnerData);
            return redirect()->route('admin.banners.index')
                            ->with('success', 'Banner berhasil ditambahkan!');

        } catch (\Exception $e) {
            Log::error('Error in storeBanner: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menambah banner.');
        }
    }

    public function editBanner($id)
    {
        try {
            $banner = Banner::typeBanner()->with('admin')->findOrFail($id);
            return view('Admin.Information.Banners.edit', compact('banner'));

        } catch (\Exception $e) {
            Log::error('Error in editBanner: ' . $e->getMessage());
            return back()->with('error', 'Banner tidak ditemukan.');
        }
    }

    public function updateBanner(Request $request, $id)
    {
        try {
            $banner = Banner::typeBanner()->findOrFail($id);

            $request->validate([
                'title' => 'required|string|max:150',
                'teks' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'is_active' => 'boolean'
            ]);

            $data = [
                'title' => $request->title,
                'teks' => $request->teks,
                'is_active' => $request->boolean('is_active', false),
            ];

            if ($request->hasFile('image')) {
                if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
                    Storage::disk('public')->delete($banner->image_path);
                }
                $data['image_path'] = $request->file('image')->store('banners', 'public');
            }

            $banner->update($data);

            return redirect()->route('admin.banners.index')
                            ->with('success', 'Banner berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('Error in updateBanner: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui banner.');
        }
    }

    public function destroyBanner($id)
    {
        try {
            $banner = Banner::typeBanner()->findOrFail($id);

            if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
                Storage::disk('public')->delete($banner->image_path);
            }

            $banner->delete();

            return redirect()->route('admin.banners.index')
                            ->with('success', 'Banner berhasil dihapus!');

        } catch (\Exception $e) {
            Log::error('Error in destroyBanner: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus banner.');
        }
    }

    public function toggleStatusBanner($id)
    {
        try {
            $banner = Banner::typeBanner()->findOrFail($id);
            $banner->update(['is_active' => !$banner->is_active]);

            $status = $banner->is_active ? 'diaktifkan' : 'dinonaktifkan';
            return back()->with('success', "Status banner berhasil {$status}!");

        } catch (\Exception $e) {
            Log::error('Error in toggleStatusBanner: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengubah status banner.');
        }
    }
    public function userPartner()
    {
        $partners = Banner::where('type', 'partner')
        ->where('is_active', 1)
        ->orderBy('created_at', 'DESC')
        ->get();
    
        return view('Admin.Information.Partner.indexUser', compact('partners'));
    }
}