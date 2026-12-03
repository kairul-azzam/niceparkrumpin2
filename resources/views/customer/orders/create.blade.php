@extends('layouts.app')

@section('title', 'Formulir Pemesanan Tiket Masuk - The Nice Park Rumpin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('tickets.index') }}" class="text-xs font-bold text-[#1E3A2E] hover:underline inline-flex items-center gap-1 mb-2.5">
            &larr; Kembali ke Katalog Tiket
        </a>
        <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0F1F17] tracking-tight">Pemesanan Tiket Masuk Umum</h1>
        <p class="text-xs sm:text-sm text-[#3D4337]/85 mt-1.5">
            Tentukan tanggal kunjungan dan jumlah tiket yang Anda perlukan. Anda dapat memesan beberapa jenis tiket sekaligus.
        </p>
    </div>

    @if ($tickets->count() > 0)
        <form method="POST" action="{{ route('customer.orders.store') }}" id="order-form" class="space-y-8">
            @csrf

            {{-- 1. Pilihan Tanggal Kunjungan --}}
            <div class="park-card p-6 sm:p-7 space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-[#C7CBB8]/60">
                    <span class="w-7 h-7 rounded-full bg-[#1E3A2E] text-[#C7CBB8] font-bold flex items-center justify-center text-xs">1</span>
                    <h2 class="font-serif text-lg font-semibold text-[#0F1F17]">Pilih Tanggal Rencana Kunjungan</h2>
                </div>

                <div class="max-w-xs">
                    <label for="visit_date" class="block text-xs font-semibold text-[#0F1F17] mb-1.5">
                        Tanggal Kedatangan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date"
                           id="visit_date"
                           name="visit_date"
                           value="{{ old('visit_date', date('Y-m-d', strtotime('+1 day'))) }}"
                           min="{{ date('Y-m-d') }}"
                           required
                           class="park-input {{ $errors->has('visit_date') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('visit_date')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px] text-[#6B7F67]">Pemesanan minimal dapat dilakukan untuk hari ini atau hari berikutnya.</p>
                </div>
            </div>

            {{-- 2. Pilihan Tiket & Kuantitas --}}
            <div class="park-card p-6 sm:p-7 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#C7CBB8]/60">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-[#1E3A2E] text-[#C7CBB8] font-bold flex items-center justify-center text-xs">2</span>
                        <h2 class="font-serif text-lg font-semibold text-[#0F1F17]">Tentukan Jumlah Tiket</h2>
                    </div>
                    <span class="text-xs text-[#6B7F67]">Pilih minimal 1 tiket</span>
                </div>

                @error('items')
                    <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-medium">
                        {{ $message }}
                    </div>
                @enderror

                <div class="divide-y divide-[#C7CBB8]/60">
                    @foreach ($tickets as $index => $ticket)
                        @php
                            $defaultQty = ($selectedTicketId === $ticket->id) ? 1 : 0;
                            $oldQty = old("items.{$index}.quantity", $defaultQty);
                        @endphp
                        <div class="py-4 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 ticket-row"
                             data-price="{{ $ticket->price }}"
                             data-ticket-id="{{ $ticket->id }}">

                            <input type="hidden" name="items[{{ $index }}][ticket_id]" value="{{ $ticket->id }}">

                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-[#C7CBB8]/35 border border-[#C7CBB8] overflow-hidden flex items-center justify-center text-[#1E3A2E] shrink-0">
                                    @if ($ticket->image && file_exists(public_path('images/tickets/' . $ticket->image)))
                                        <img src="{{ asset('images/tickets/' . $ticket->image) }}" alt="{{ $ticket->name }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-[#0F1F17]">{{ $ticket->name }}</h4>
                                    <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                                        @if ($ticket->hasDiscount())
                                            <span class="text-[11px] line-through text-[#6B7F67] font-semibold">
                                                Rp {{ number_format($ticket->original_price, 0, ',', '.') }}
                                            </span>
                                            <span class="px-1.5 py-0.5 rounded bg-[#1E3A2E] text-[#C7CBB8] text-[10px] font-bold">
                                                -{{ $ticket->discount_percentage }}%
                                            </span>
                                            <span class="text-xs font-extrabold text-[#1E3A2E]">
                                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-xs font-extrabold text-[#1E3A2E]">
                                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                            </span>
                                        @endif
                                        <span class="font-normal text-[#6B7F67] text-[11px]">/orang</span>
                                    </div>
                                    <div class="text-[11px] text-[#6B7F67] mt-0.5">Sisa stok: {{ number_format($ticket->stock) }} tiket</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 sm:self-center">
                                <span class="text-xs font-semibold text-[#6B7F67]">Jumlah:</span>
                                <div class="flex items-center border border-[#C7CBB8] rounded-xl bg-white overflow-hidden">
                                    <button type="button"
                                            class="btn-decrement px-3 py-1.5 text-[#3D4337] hover:bg-[#F3F4EE] font-bold transition text-sm cursor-pointer">
                                        -
                                    </button>
                                    <input type="number"
                                           name="items[{{ $index }}][quantity]"
                                           value="{{ $oldQty }}"
                                           min="0"
                                           max="{{ $ticket->stock }}"
                                           class="input-qty w-14 text-center border-0 p-0 text-sm font-bold text-[#0F1F17] focus:ring-0"
                                           data-index="{{ $index }}">
                                    <button type="button"
                                            class="btn-increment px-3 py-1.5 text-[#3D4337] hover:bg-[#F3F4EE] font-bold transition text-sm cursor-pointer">
                                        +
                                    </button>
                                </div>
                                <div class="w-24 text-right">
                                    <span class="subtotal-display text-xs font-bold text-[#0F1F17]">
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
            <div class="bg-[#0F1F17] text-[#FAFAF6] p-6 sm:p-8 rounded-3xl flex flex-col sm:flex-row sm:items-center justify-between gap-6 border border-[#3E5A3F]/40">
                <div>
                    <span class="text-xs uppercase tracking-wider text-[#C7CBB8] font-bold block mb-1">Total Tagihan Pemesanan</span>
                    <div id="grand-total" class="text-3xl font-extrabold text-[#FAFAF6]">
                        Rp 0
                    </div>
                    <p class="text-xs text-[#C7CBB8]/75 mt-1">
                        *Total akhir dihitung murni di server secara aman sesuai harga resmi tiket.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('tickets.index') }}"
                       class="px-5 py-3 rounded-full text-xs font-bold text-[#C7CBB8] hover:bg-[#1E3A2E] transition">
                        Batal
                    </a>
                    <button type="submit"
                            id="btn-submit"
                            class="px-6 py-3.5 rounded-full font-bold text-[#0F1F17] bg-[#C7CBB8] hover:bg-[#d7dac9] transition text-sm cursor-pointer">
                        Konfirmasi & Pesan Tiket &rarr;
                    </button>
                </div>
            </div>
        </form>
    @else
        <div class="park-card p-12 text-center">
            <h3 class="font-serif text-lg font-semibold text-[#0F1F17]">Belum Ada Tiket yang Dapat Dipesan</h3>
            <p class="text-xs text-[#6B7F67] mt-1">Stok tiket umum saat ini sedang tidak tersedia.</p>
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

        calculateGrandTotal();
    });
</script>
@endsection
