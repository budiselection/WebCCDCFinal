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
     /**
     * Menampilkan halaman Visi
     */
    public function indexVisi()
    {
        try {
            $visi = Banner::typeVisi()
                         ->active()
                         ->with('admin')
                         ->firstOrNew(['type' => Banner::TYPE_VISI]);

            if (!$visi->exists) {
                $visi->fill([
                    'banner_id'   => 0,
                    'title'       => 'Visi - CCDC',
                    'teks'        => '<p>Menjadi pusat inovasi dan pengembangan teknologi terkemuka yang mampu menghasilkan sumber daya manusia unggul dan berdaya saing global.</p>',
                    'image_path'  => null,
                ]);
            }

            return view('Admin.Information.Visi.index', compact('visi'));

        } catch (\Exception $e) {
            Log::error('Error in indexVisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data Visi.');
        }
    }

    /**
     * Menampilkan form edit Visi
     */
    public function editVisi()
    {
        try {
            $visi = Banner::typeVisi()->firstOrNew(['type' => Banner::TYPE_VISI]);
            return view('Admin.Information.Visi.edit', compact('visi'));

        } catch (\Exception $e) {
            Log::error('Error in editVisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat form edit.');
        }
    }

    /**
     * Update data Visi
     */
    public function updateVisi(Request $request)
    {
        try {
            $request->validate([
                'title'     => 'required|string|max:150',
                'teks'      => 'required|string',
                'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'is_active' => 'boolean',
            ]);

            if (!Auth::check()) {
                return back()->with('error', 'Anda harus login untuk memperbarui data.');
            }

            $visi = Banner::typeVisi()->firstOrNew(['type' => Banner::TYPE_VISI]);

            $data = $request->only(['title', 'teks']);
            $data['is_active'] = $request->boolean('is_active', true);
            $data['type'] = Banner::TYPE_VISI;
            $data['created_by'] = Auth::id();

            if ($request->hasFile('image')) {
                if ($visi->image_path && Storage::disk('public')->exists($visi->image_path)) {
                    Storage::disk('public')->delete($visi->image_path);
                }
                $data['image_path'] = $request->file('image')->store('visi-misi', 'public');
            }

            $visi->fill($data)->save();

            return redirect()->route('admin.visi.index')
                             ->with('success', 'Visi berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('Error in updateVisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui data.');
        }
    }

    /**
     * Toggle status aktif Visi
     */
    public function toggleStatusVisi()
    {
        try {
            $visi = Banner::typeVisi()->first();
            
            if (!$visi) {
                return back()->with('error', 'Data Visi tidak ditemukan.');
            }

            $visi->update([
                'is_active' => !$visi->is_active
            ]);

            $status = $visi->is_active ? 'diaktifkan' : 'dinonaktifkan';
            return back()->with('success', "Visi berhasil {$status}!");

        } catch (\Exception $e) {
            Log::error('Error in toggleStatusVisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengubah status Visi.');
        }
    }

    /**
     * ===========================================
     * MISI
     * ===========================================
     */

    /**
     * Menampilkan halaman Misi
     */
    public function indexMisi()
    {
        try {
            $misi = Banner::typeMisi()
                         ->active()
                         ->with('admin')
                         ->firstOrNew(['type' => Banner::TYPE_MISI]);

            if (!$misi->exists) {
                $misi->fill([
                    'banner_id'   => 0,
                    'title'       => 'Misi - CCDC',
                    'teks'        => '<ul><li>Mengembangkan sumber daya manusia yang kompeten di bidang teknologi</li><li>Menciptakan inovasi teknologi yang bermanfaat bagi masyarakat</li><li>Membangun kolaborasi dengan industri dan institusi pendidikan</li><li>Menyelenggarakan pelatihan dan workshop teknologi terkini</li></ul>',
                    'image_path'  => null,
                ]);
            }

            return view('Admin.Information.Misi.index', compact('misi'));

        } catch (\Exception $e) {
            Log::error('Error in indexMisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data Misi.');
        }
    }

    /**
     * Menampilkan form edit Misi
     */
    public function editMisi()
    {
        try {
            $misi = Banner::typeMisi()->firstOrNew(['type' => Banner::TYPE_MISI]);
            return view('Admin.Information.Misi.edit', compact('misi'));

        } catch (\Exception $e) {
            Log::error('Error in editMisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat form edit.');
        }
    }

    /**
     * Update data Misi
     */
    public function updateMisi(Request $request)
    {
        try {
            $request->validate([
                'title'     => 'required|string|max:150',
                'teks'      => 'required|string',
                'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'is_active' => 'boolean',
            ]);

            if (!Auth::check()) {
                return back()->with('error', 'Anda harus login untuk memperbarui data.');
            }

            $misi = Banner::typeMisi()->firstOrNew(['type' => Banner::TYPE_MISI]);

            $data = $request->only(['title', 'teks']);
            $data['is_active'] = $request->boolean('is_active', true);
            $data['type'] = Banner::TYPE_MISI;
            $data['created_by'] = Auth::id();

            if ($request->hasFile('image')) {
                if ($misi->image_path && Storage::disk('public')->exists($misi->image_path)) {
                    Storage::disk('public')->delete($misi->image_path);
                }
                $data['image_path'] = $request->file('image')->store('visi-misi', 'public');
            }

            $misi->fill($data)->save();

            return redirect()->route('admin.misi.index')
                             ->with('success', 'Misi berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('Error in updateMisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui data.');
        }
    }

    /**
     * Toggle status aktif Misi
     */
    public function toggleStatusMisi()
    {
        try {
            $misi = Banner::typeMisi()->first();
            
            if (!$misi) {
                return back()->with('error', 'Data Misi tidak ditemukan.');
            }

            $misi->update([
                'is_active' => !$misi->is_active
            ]);

            $status = $misi->is_active ? 'diaktifkan' : 'dinonaktifkan';
            return back()->with('success', "Misi berhasil {$status}!");

        } catch (\Exception $e) {
            Log::error('Error in toggleStatusMisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengubah status Misi.');
        }
    }

    /**
    * Menampilkan halaman Visi & Misi untuk user
    */
    public function userVisiMisi()

    {

        try {
            $visi = Banner::typeVisi()
            ->active()
            ->first();
            $misi = Banner::typeMisi()
            ->active()
            ->first();
            return view('Admin.Information.visiMisi', compact('visi', 'misi'));
        } catch (\Exception $e) {
            Log::error('Error in userVisiMisi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat data Visi & Misi.');
        }
    }
}