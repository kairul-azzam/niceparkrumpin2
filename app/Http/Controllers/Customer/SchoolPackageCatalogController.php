<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\SchoolPackage;
use Illuminate\View\View;

class SchoolPackageCatalogController extends Controller
{
    /**
     * Menampilkan katalog semua paket kunjungan sekolah.
     */
    public function index(): View
    {
        $packages = SchoolPackage::latest()->paginate(9);

        return view('customer.school-packages.index', compact('packages'));
    }

    /**
     * Menampilkan detail satu paket sekolah, fasilitas, dan simulasi biaya.
     */
    public function show(SchoolPackage $schoolPackage): View
    {
        // Paket lain sebagai opsi pembanding
        $otherPackages = SchoolPackage::where('id', '!=', $schoolPackage->id)
            ->limit(3)
            ->get();

        return view('customer.school-packages.show', compact('schoolPackage', 'otherPackages'));
    }
}
