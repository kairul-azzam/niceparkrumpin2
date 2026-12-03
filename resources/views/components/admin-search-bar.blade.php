@props([
    'action',
    'placeholder' => 'Cari data...',
    'search' => '',
    'status' => null,
    'perPage' => 10,
    'resetUrl' => null,
])

<form method="GET" action="{{ $action }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
    @if ($status)
        <input type="hidden" name="status" value="{{ $status }}">
    @endif

    <div class="relative flex-grow">
        <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-[#6B7F67]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </span>
        <input type="text"
               name="search"
               value="{{ $search }}"
               placeholder="{{ $placeholder }}"
               class="w-full pl-10 pr-4 py-2 rounded-xl text-xs bg-white border border-[#C7CBB8] text-[#0F1F17] placeholder-[#6B7F67]/70 focus:outline-none focus:ring-2 focus:ring-[#1E3A2E]">
    </div>

    <div class="flex items-center gap-2">
        <select name="per_page"
                onchange="this.form.submit()"
                aria-label="Jumlah data per halaman"
                class="px-3 py-2 rounded-xl text-xs bg-white border border-[#C7CBB8] text-[#3D4337] font-semibold focus:outline-none focus:ring-2 focus:ring-[#1E3A2E]">
            @foreach ([10, 25, 50] as $size)
                <option value="{{ $size }}" @selected((int) $perPage === $size)>{{ $size }} / hal</option>
            @endforeach
        </select>

        <button type="submit"
                class="px-4 py-2 rounded-xl text-xs font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition cursor-pointer whitespace-nowrap">
            Cari
        </button>

        @if (filled($search))
            <a href="{{ $resetUrl ?? $action }}"
               class="px-3.5 py-2 rounded-xl text-xs font-semibold text-[#3D4337] bg-[#F3F4EE] hover:bg-[#C7CBB8]/40 border border-[#C7CBB8] transition whitespace-nowrap">
                Reset
            </a>
        @endif
    </div>
</form>
