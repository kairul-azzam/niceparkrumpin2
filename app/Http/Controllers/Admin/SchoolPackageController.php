<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SchoolPackageRequest;
use App\Models\SchoolPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class SchoolPackageController extends Controller
{
    /**
     * Menampilkan daftar semua paket kunjungan sekolah.
     */
    public function index(): View
    {
        // Eager load withCount schoolApplications untuk mencegah N+1 Query
        $packages = SchoolPackage::withCount('schoolApplications')->latest()->paginate(10);

        return view('admin.school-packages.index', compact('packages'));
    }

    /**
     * Menampilkan formulir tambah paket sekolah baru.
     */
    public function create(): View
    {
        return view('admin.school-packages.create');
    }

    /**
     * Menyimpan data paket sekolah ke database.
     */
    public function store(SchoolPackageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/packages'), $fileName);
            $validated['image'] = $fileName;
        }

        SchoolPackage::create($validated);

        return redirect()->route('admin.school-packages.index')
            ->with('success', 'Paket kunjungan sekolah baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit paket sekolah.
     */
    public function edit(SchoolPackage $schoolPackage): View
    {
        return view('admin.school-packages.edit', compact('schoolPackage'));
    }

    /**
     * Memperbarui data paket sekolah di database.
     */
    public function update(SchoolPackageRequest $request, SchoolPackage $schoolPackage): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($schoolPackage->image && File::exists(public_path('images/packages/' . $schoolPackage->image))) {
                File::delete(public_path('images/packages/' . $schoolPackage->image));
            }

            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/packages'), $fileName);
            $validated['image'] = $fileName;
        }

        $schoolPackage->update($validated);

        return redirect()->route('admin.school-packages.index')
            ->with('success', 'Data paket sekolah "' . $schoolPackage->name . '" berhasil diperbarui.');
    }

    /**
     * Menghapus paket sekolah dari database.
     */
    public function destroy(SchoolPackage $schoolPackage): RedirectResponse
    {
        // Pengecekan Integritas Data:
        // Jangan hapus paket jika ada pengajuan sekolah yang menggunakan paket ini
        if ($schoolPackage->schoolApplications()->exists()) {
            return back()->with('error', 'Paket sekolah ini tidak dapat dihapus karena sudah memiliki data pengajuan dari pihak sekolah.');
        }

        if ($schoolPackage->image && File::exists(public_path('images/packages/' . $schoolPackage->image))) {
            File::delete(public_path('images/packages/' . $schoolPackage->image));
        }

        $packageName = $schoolPackage->name;
        $schoolPackage->delete();

        return redirect()->route('admin.school-packages.index')
            ->with('success', 'Paket sekolah "' . $packageName . '" berhasil dihapus.');
    }
}
