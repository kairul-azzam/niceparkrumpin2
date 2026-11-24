@extends('layouts.app')

@section('title', 'Formulir Pemesanan Tiket Masuk - The Nice Park Rumpin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('tickets.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline flex items-center gap-1 mb-2">
            &larr; Kembali ke Katalog Tiket
        </a>
        <h1 class="text-2xl sm:text-3xl font-black text-stone-900 tracking-tight">Pemesanan Tiket Masuk Umum</h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-1">
            Tentukan tanggal kunjungan dan jumlah tiket yang Anda perlukan. Anda dapat memesan beberapa jenis tiket sekaligus.
        </p>
    </div>

    @if ($tickets->count() > 0)
        <form method="POST" action="{{ route('customer.orders.store') }}" id="order-form" class="space-y-8">
            @csrf

            {{-- 1. Pilihan Tanggal Kunjungan --}}
            <div class="bg-white p-6 sm:p-7 rounded-3xl border border-stone-200/90 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-stone-100">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs">1</span>
                    <h2 class="text-base font-bold text-stone-900">Pilih Tanggal Rencana Kunjungan</h2>
                </div>

                <div class="max-w-xs">
                    <label for="visit_date" class="block text-xs font-semibold text-stone-700 mb-1.5">
                        Tanggal Kedatangan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date"
                           id="visit_date"
                           name="visit_date"
                           value="{{ old('visit_date', date('Y-m-d', strtotime('+1 day'))) }}"
                           min="{{ date('Y-m-d') }}"
                           required
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('visit_date') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    @error('visit_date')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px] text-stone-400">Pemesanan minimal dapat dilakukan untuk hari ini atau hari berikutnya.</p>
                </div>
            </div>

            {{-- 2. Pilihan Tiket & Kuantitas --}}
            <div class="bg-white p-6 sm:p-7 rounded-3xl border border-stone-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs">2</span>
                        <h2 class="text-base font-bold text-stone-900">Tentukan Jumlah Tiket</h2>
                    </div>
                    <span class="text-xs text-stone-400">Pilih minimal 1 tiket</span>
                </div>

                @error('items')
                    <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-medium">
                        {{ $message }}
                    </div>
                @enderror

                <div class="divide-y divide-stone-100">
                    @foreach ($tickets as $index => $ticket)
                        @php
                            $defaultQty = ($selectedTicketId === $ticket->id) ? 1 : 0;
                            $oldQty = old("items.{$index}.quantity", $defaultQty);
                        @endphp
                        <div class="py-4 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 ticket-row"
                             data-price="{{ $ticket->price }}"
                             data-ticket-id="{{ $ticket->id }}">

                            {{-- Hidden Ticket ID --}}
                            <input type="hidden" name="items[{{ $index }}][ticket_id]" value="{{ $ticket->id }}">

                            {{-- Info Tiket --}}
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-stone-100 border border-stone-200 overflow-hidden flex items-center justify-center text-xl shrink-0">
                                    @if ($ticket->image && file_exists(public_path('images/tickets/' . $ticket->image)))
                                        <img src="{{ asset('images/tickets/' . $ticket->image) }}" alt="{{ $ticket->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span>🎟️</span>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-stone-900">{{ $ticket->name }}</h4>
                                    <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                                        @if ($ticket->hasDiscount())
                                            <span class="text-[11px] line-through text-stone-400 font-semibold">
                                                Rp {{ number_format($ticket->original_price, 0, ',', '.') }}
                                            </span>
                                            <span class="px-1.5 py-0.2 rounded bg-rose-500 text-white text-[10px] font-black">
                                                -{{ $ticket->discount_percentage }}%
                                            </span>
                                            <span class="text-xs font-black text-rose-600">
                                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-xs font-extrabold text-emerald-700">
                                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                            </span>
                                        @endif
                                        <span class="font-normal text-stone-400 text-[11px]">/orang</span>
                                    </div>
                                    <div class="text-[11px] text-stone-400 mt-0.5">Sisa stok: {{ number_format($ticket->stock) }} tiket</div>
                                </div>
                            </div>

                            {{-- Input Kuantitas --}}
                            <div class="flex items-center gap-3 sm:self-center">
                                <span class="text-xs font-semibold text-stone-500">Jumlah:</span>
                                <div class="flex items-center border border-stone-300 rounded-xl bg-white overflow-hidden shadow-2xs">
                                    <button type="button"
                                            class="btn-decrement px-3 py-1.5 text-stone-500 hover:bg-stone-100 font-bold transition text-sm">
                                        -
                                    </button>
                                    <input type="number"
                                           name="items[{{ $index }}][quantity]"
                                           value="{{ $oldQty }}"
                                           min="0"
                                           max="{{ $ticket->stock }}"
                                           class="input-qty w-14 text-center border-0 p-0 text-sm font-bold text-stone-800 focus:ring-0"
                                           data-index="{{ $index }}">
                                    <button type="button"
                                            class="btn-increment px-3 py-1.5 text-stone-500 hover:bg-stone-100 font-bold transition text-sm">
                                        +
                                    </button>
                                </div>
                                <div class="w-24 text-right">
                                    <span class="subtotal-display text-xs font-bold text-stone-800">
                                        Rp {{ number_format($ticket->price * $oldQty, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        @error("items.{$index}.quantity")
                            <p class="text-xs text-rose-600 font-medium -mt-2 mb-2">{{ $message }}</p>
                        @enderror
                    @endforeach
                </div>
            </div>

            {{-- 3. Ringkasan & Konfirmasi Pemesanan --}}
            <div class="bg-emerald-950 text-white p-6 sm:p-8 rounded-3xl shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div>
                    <span class="text-xs uppercase tracking-wider text-emerald-300 font-bold block mb-1">Total Tagihan Pemesanan</span>
                    <div id="grand-total" class="text-3xl font-black text-white">
                        Rp 0
                    </div>
                    <p class="text-xs text-emerald-200/80 mt-1">
                        *Total akhir dihitung murni di server secara aman sesuai harga resmi tiket.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('tickets.index') }}"
                       class="px-5 py-3 rounded-xl text-xs font-bold text-emerald-200 hover:bg-emerald-900 transition">
                        Batal
                    </a>
                    <button type="submit"
                            id="btn-submit"
                            class="px-6 py-3.5 rounded-xl font-bold text-emerald-950 bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-200 shadow-md shadow-emerald-900/40 transition text-sm">
                        Konfirmasi & Pesan Tiket &rarr;
                    </button>
                </div>
            </div>
        </form>
    @else
        <div class="bg-white rounded-3xl border border-stone-200 p-12 text-center">
            <span class="text-5xl block mb-3">🎫</span>
            <h3 class="text-base font-bold text-stone-800">Belum Ada Tiket yang Dapat Dipesan</h3>
            <p class="text-xs text-stone-500 mt-1">Stok tiket umum saat ini sedang tidak tersedia.</p>
        </div>
    @endif
</div>

{{-- Script Kalkulasi Estimasi Real-Time --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rows = document.querySelectorAll('.ticket-row');
        const grandTotalDisplay = document.getElementById('grand-total');

        function calculateGrandTotal() {
            let total = 0;
            rows.forEach(row => {
                const price = parseFloat(row.dataset.price) || 0;
                const input = row.querySelector('.input-qty');
                const subtotalDisplay = row.querySelector('.subtotal-display');
                const qty = parseInt(input.value) || 0;

                const subtotal = price * qty;
                total += subtotal;

                if (subtotalDisplay) {
                    subtotalDisplay.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                }
            });

            if (grandTotalDisplay) {
                grandTotalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }
        }

        rows.forEach(row => {
            const input = row.querySelector('.input-qty');
            const btnDec = row.querySelector('.btn-decrement');
            const btnInc = row.querySelector('.btn-increment');
            const max = parseInt(input.getAttribute('max')) || 999;

            btnDec.addEventListener('click', () => {
                let val = parseInt(input.value) || 0;
                if (val > 0) {
                    input.value = val - 1;
                    calculateGrandTotal();
                }
            });

            btnInc.addEventListener('click', () => {
                let val = parseInt(input.value) || 0;
                if (val < max) {
                    input.value = val + 1;
                    calculateGrandTotal();
                }
            });

            input.addEventListener('input', () => {
                let val = parseInt(input.value);
                if (isNaN(val) || val < 0) input.value = 0;
                if (val > max) input.value = max;
                calculateGrandTotal();
            });
        });

        // Hitung total saat halaman pertama kali termuat
        calculateGrandTotal();
    });
</script>
@endsection
