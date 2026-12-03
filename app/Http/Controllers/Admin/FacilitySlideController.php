<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilitySlideRequest;
use App\Models\FacilitySlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class FacilitySlideController extends Controller
{
    /**
     * Menampilkan daftar gambar fasilitas untuk slide beranda.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = $this->resolvePerPage($request, 10);

        $slides = FacilitySlide::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('caption', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.facility-slides.index', compact('slides', 'search', 'perPage'));
    }

    /**
     * Menampilkan form tambah slide fasilitas baru.
     */
    public function create(): View
    {
        return view('admin.facility-slides.create');
    }

    /**
     * Menyimpan slide fasilitas baru ke database.
     */
    public function store(FacilitySlideRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $directory = public_path('images/facilities');
            File::ensureDirectoryExists($directory);

            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $fileName);
            $validated['image'] = $fileName;
        }

        FacilitySlide::create($validated);

        return redirect()->route('admin.facility-slides.index')
            ->with('success', 'Gambar fasilitas baru berhasil ditambahkan ke slide beranda.');
    }

    /**
     * Menampilkan form edit slide fasilitas.
     */
    public function edit(FacilitySlide $facilitySlide): View
    {
        return view('admin.facility-slides.edit', compact('facilitySlide'));
    }

    /**
     * Memperbarui data slide fasilitas.
     */
    public function update(FacilitySlideRequest $request, FacilitySlide $facilitySlide): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $directory = public_path('images/facilities');
            File::ensureDirectoryExists($directory);

            if ($facilitySlide->image && File::exists($directory . DIRECTORY_SEPARATOR . $facilitySlide->image)) {
                File::delete($directory . DIRECTORY_SEPARATOR . $facilitySlide->image);
            }

            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $fileName);
            $validated['image'] = $fileName;
        }

        $facilitySlide->update($validated);

        return redirect()->route('admin.facility-slides.index')
            ->with('success', 'Slide fasilitas "' . $facilitySlide->title . '" berhasil diperbarui.');
    }

    /**
     * Menghapus slide fasilitas.
     */
    public function destroy(FacilitySlide $facilitySlide): RedirectResponse
    {
        $imagePath = public_path('images/facilities/' . $facilitySlide->image);
        if ($facilitySlide->image && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $title = $facilitySlide->title;
        $facilitySlide->delete();

        return redirect()->route('admin.facility-slides.index')
            ->with('success', 'Slide fasilitas "' . $title . '" berhasil dihapus.');
    }
}
