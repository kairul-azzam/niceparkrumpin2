<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreSchoolApplicationRequest;
use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Services\SchoolApplicationService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SchoolApplicationController extends Controller
{
    /**
     * Menampilkan daftar riwayat pengajuan paket sekolah milik customer yang login.
     */
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Eager load schoolPackage, payment, dan eTicket untuk mencegah masalah N+1 Query
        $applications = $user->schoolApplications()
            ->with(['schoolPackage', 'payment', 'eTicket'])
            ->latest()
            ->paginate(10);

        return view('customer.school-applications.index', compact('applications'));
    }

    /**
     * Menampilkan formulir pendaftaran/pengajuan kunjungan sekolah.
     */
    public function create(Request $request): View
    {
        $packages = SchoolPackage::all();
        $selectedPackageId = (int) $request->query('package_id');

        return view('customer.school-applications.create', compact('packages', 'selectedPackageId'));
    }

    /**
     * Memproses penyimpanan pengajuan paket sekolah baru.
     */
    public function store(StoreSchoolApplicationRequest $request, SchoolApplicationService $service): RedirectResponse
    {
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();

            $application = $service->createApplication($user, $request->validated());

            return redirect()->route('customer.school-applications.show', $application)
                ->with('success', 'Pengajuan paket kunjungan sekolah berhasil dikirim! Mohon menunggu persetujuan dari Administrator.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Menampilkan detail status satu pengajuan sekolah.
     */
    public function show(SchoolApplication $schoolApplication, \App\Services\MidtransService $midtransService): View
    {
        // Otorisasi Policy: memastikan customer hanya bisa melihat pengajuan miliknya sendiri
        Gate::authorize('view', $schoolApplication);

        // Jika sudah disetujui admin dan pernah membuka pembayaran, cek status realtime ke Midtrans API
        if ($schoolApplication->status === SchoolApplication::STATUS_APPROVED && $schoolApplication->payment?->transaction_id) {
            $midtransService->syncTransactionStatus($schoolApplication->payment->transaction_id);
            $schoolApplication->refresh();
        }

        $schoolApplication->load(['schoolPackage', 'payment', 'eTicket']);

        return view('customer.school-applications.show', compact('schoolApplication'));
    }
}
