@props(['paginator'])

@if ($paginator->total() > 0)
    <div class="px-6 py-4 border-t border-[#C7CBB8] bg-[#F3F4EE] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-xs text-[#6B7F67] font-medium">
            Menampilkan
            <span class="font-bold text-[#0F1F17]">{{ $paginator->firstItem() }}</span>–<span class="font-bold text-[#0F1F17]">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-bold text-[#0F1F17]">{{ $paginator->total() }}</span>
            data
        </div>

        @if ($paginator->hasPages())
            <div>
                {{ $paginator->links() }}
            </div>
        @endif
    </div>
@endif
