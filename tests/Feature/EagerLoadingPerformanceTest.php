<?php

namespace Tests\Feature;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\SchoolApplication;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EagerLoadingPerformanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuktikan pencegahan N+1 Query pada Daftar Pesanan (Orders).
     *
     * Tanpa Eager Loading:
     * - 1 query ambil semua orders
     * - N query ambil user masing-masing order
     * - N query ambil orderDetails masing-masing order
     * - N query ambil ticket masing-masing orderDetails
     * Total = 1 + 3N queries (Untuk 10 orders = 31 queries).
     *
     * Dengan Eager Loading (with):
     * - 1 query ambil orders
     * - 1 query ambil semua users terkait (whereIn)
     * - 1 query ambil semua orderDetails terkait (whereIn)
     * - 1 query ambil semua tickets terkait (whereIn)
     * Total = Tepat 4 queries konstan, tidak peduli ada berapa pesanan.
     */
    public function test_orders_eager_loading_prevents_n_plus_one_queries(): void
    {
        $ticket = Ticket::factory()->create();
        $users = User::factory()->count(10)->create(['role' => User::ROLE_CUSTOMER]);

        foreach ($users as $user) {
            $order = Order::factory()->create([
                'user_id' => $user->id,
            ]);
            $order->orderDetails()->create([
                'ticket_id' => $ticket->id,
                'quantity'  => 2,
                'price'     => $ticket->price,
            ]);
        }

        // ==========================================
        // 1. SIMULASI SEBELUM OPTIMASI (TANPA WITH)
        // ==========================================
        DB::flushQueryLog();
        DB::enableQueryLog();

        $lazyOrders = Order::all();
        foreach ($lazyOrders as $order) {
            // Mengakses relasi satu per satu menyebabkan query dieksekusi berulang kali (N+1)
            $userName = $order->user->name;
            foreach ($order->orderDetails as $detail) {
                $ticketName = $detail->ticket->name;
            }
        }

        $lazyQueriesCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        // ==========================================
        // 2. SIMULASI SESUDAH OPTIMASI (EAGER LOADING)
        // ==========================================
        DB::flushQueryLog();
        DB::enableQueryLog();

        $eagerOrders = Order::with(['user', 'orderDetails.ticket'])->get();
        foreach ($eagerOrders as $order) {
            // Relasi sudah dimuat di awal dalam memory, 0 query tambahan saat loop
            $userName = $order->user->name;
            foreach ($order->orderDetails as $detail) {
                $ticketName = $detail->ticket->name;
            }
        }

        $eagerQueriesCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        // Verifikasi hasil: Eager loading harus jauh lebih hemat dibanding N+1
        // Untuk 10 data: 31 query vs 4 query (penghematan ~87%)
        $this->assertGreaterThan($eagerQueriesCount, $lazyQueriesCount);
        $this->assertEquals(4, $eagerQueriesCount, "Eager loading hanya boleh mengeksekusi 4 query konstan.");
        $this->assertGreaterThanOrEqual(21, $lazyQueriesCount, "N+1 query mengeksekusi puluhan query berulang.");
    }

    /**
     * Membuktikan pencegahan N+1 Query pada Daftar Pengajuan Sekolah (School Applications).
     *
     * Tanpa with : 1 + 10 (user) + 10 (package) = 21 queries.
     * Dengan with: tepat 3 queries (applications, users, packages).
     */
    public function test_school_applications_eager_loading_prevents_n_plus_one_queries(): void
    {
        $package = SchoolPackage::factory()->create();
        $users = User::factory()->count(10)->create(['role' => User::ROLE_CUSTOMER]);

        foreach ($users as $user) {
            SchoolApplication::factory()->create([
                'user_id'           => $user->id,
                'school_package_id' => $package->id,
            ]);
        }

        // 1. Tanpa Eager Loading
        DB::flushQueryLog();
        DB::enableQueryLog();

        $lazyApps = SchoolApplication::all();
        foreach ($lazyApps as $app) {
            $userName = $app->user->name;
            $packageName = $app->schoolPackage->name;
        }

        $lazyCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        // 2. Dengan Eager Loading
        DB::flushQueryLog();
        DB::enableQueryLog();

        $eagerApps = SchoolApplication::with(['user', 'schoolPackage'])->get();
        foreach ($eagerApps as $app) {
            $userName = $app->user->name;
            $packageName = $app->schoolPackage->name;
        }

        $eagerCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertGreaterThan($eagerCount, $lazyCount);
        $this->assertEquals(3, $eagerCount, "Eager loading pengajuan sekolah tepat 3 query.");
        $this->assertEquals(21, $lazyCount, "Tanpa eager loading terjadi 21 query (1 + 10 + 10).");
    }

    /**
     * Membuktikan pencegahan N+1 Query pada Daftar E-Ticket.
     */
    public function test_e_tickets_eager_loading_efficiency(): void
    {
        $ticket = Ticket::factory()->create();
        $package = SchoolPackage::factory()->create();
        $user = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        // Buat 5 e-ticket dari pesanan
        for ($i = 0; $i < 5; $i++) {
            $order = Order::factory()->create(['user_id' => $user->id]);
            $order->orderDetails()->create([
                'ticket_id' => $ticket->id,
                'quantity'  => 1,
                'price'     => $ticket->price,
            ]);
            ETicket::create([
                'order_id'    => $order->id,
                'ticket_code' => ETicket::generateCode(),
                'issued_at'   => now(),
                'status'      => ETicket::STATUS_ACTIVE,
            ]);
        }

        // Pengujian query count dengan eager loading pada halaman admin e-tickets
        DB::flushQueryLog();
        DB::enableQueryLog();

        $eTickets = ETicket::with([
            'order.user',
            'order.orderDetails.ticket',
            'schoolApplication.user',
            'schoolApplication.schoolPackage'
        ])->get();

        foreach ($eTickets as $et) {
            $owner = $et->order ?? $et->schoolApplication;
            $ownerName = $owner?->user?->name;
        }

        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        // Query konstan dan optimal (tidak ada query di dalam loop foreach)
        $this->assertLessThanOrEqual(6, $queryCount);
    }
}
