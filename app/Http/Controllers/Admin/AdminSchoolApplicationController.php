<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectSchoolApplicationRequest;
use App\Models\SchoolApplication;
use App\Services\SchoolApplicationService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSchoolApplicationController extends Controller
{
    /**
     * Menampilkan daftar semua pengajuan paket sekolah dari seluruh pelanggan.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));
        $perPage = $this->resolvePerPage($request, 10);

        // Eager loading user, schoolPackage, dan payment untuk mencegah masalah N+1 Query
        $applicationsQuery = SchoolApplication::with(['user', 'schoolPackage', 'payment'])
            ->latest();

        if ($status && in_array($status, ['pending', 'approved', 'rejected', 'paid'], true)) {
            $applicationsQuery->where('status', $status);
        }

        if ($search !== '') {
            $applicationsQuery->where(function ($q) use ($search) {
                $q->where('school_name', 'like', "%{$search}%")
                  ->orWhere('responsible_person', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('schoolPackage', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $applications = $applicationsQuery->paginate($perPage)->withQueryString();

        return view('admin.school-applications.index', compact('applications', 'status', 'search', 'perPage'));
    }

    /**
     * Menampilkan detail rincian pengajuan sekolah untuk ditinjau oleh Admin.
     */
    public function show(SchoolApplication $schoolApplication): View
    {
        $schoolApplication->load(['user', 'schoolPackage', 'payment', 'eTicket']);

        return view('admin.school-applications.show', compact('schoolApplication'));
    }

    /**
     * Memproses persetujuan (approval) pengajuan sekolah.
     */
    public function approve(SchoolApplication $schoolApplication, SchoolApplicationService $service): RedirectResponse
    {
        try {
            $service->approve($schoolApplication);

            return redirect()->route('admin.school-applications.show', $schoolApplication)
                ->with('success', 'Pengajuan kunjungan sekolah "' . $schoolApplication->school_name . '" berhasil disetujui. Pelanggan kini dapat melanjutkan ke proses pembayaran.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Memproses penolakan (rejection) pengajuan sekolah beserta alasan penolakannya.
     */
    public function reject(RejectSchoolApplicationRequest $request, SchoolApplication $schoolApplication, SchoolApplicationService $service): RedirectResponse
    {
        try {
            $service->reject($schoolApplication, $request->input('rejection_reason'));

            return redirect()->route('admin.school-applications.show', $schoolApplication)
                ->with('info', 'Pengajuan kunjungan sekolah "' . $schoolApplication->school_name . '" telah ditolak dengan alasan yang tercatat.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
