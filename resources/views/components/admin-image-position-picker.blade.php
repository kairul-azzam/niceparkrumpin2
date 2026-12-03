@props([
    'value' => '50% 50%',
    'imageUrl' => null,
    'fileInputId' => 'image',
])

@php
    $raw = old('image_position', $value ?: '50% 50%');
    $parts = preg_split('/\s+/', trim($raw));
    $posX = isset($parts[0]) && str_ends_with($parts[0], '%') ? (int) rtrim($parts[0], '%') : 50;
    $posY = isset($parts[1]) && str_ends_with($parts[1], '%') ? (int) rtrim($parts[1], '%') : 50;
    $posX = max(0, min(100, $posX));
    $posY = max(0, min(100, $posY));
@endphp

<div class="rounded-2xl border border-[#C7CBB8] bg-[#F3F4EE] p-4 space-y-4" data-image-position-picker>
    <input type="hidden" name="image_position" value="{{ $posX }}% {{ $posY }}%" data-pos-input>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <span class="block text-xs font-bold text-[#0F1F17]">Posisi Fokus Foto (Agar Bagian Penting Tidak Terpotong)</span>
            <span class="text-[11px] text-[#6B7F67]">Geser slider atau pilih preset untuk mengatur bagian foto yang tampil di kartu katalog.</span>
        </div>
        <span class="font-mono text-[11px] font-bold text-[#1E3A2E] bg-white px-2.5 py-1 rounded-lg border border-[#C7CBB8] self-start sm:self-auto" data-pos-label>
            {{ $posX }}% {{ $posY }}%
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
        {{-- Live Preview Kartu (rasio 4:3 seperti katalog) --}}
        <div class="md:col-span-5">
            <div class="relative aspect-[4/3] w-full overflow-hidden rounded-xl border-2 border-[#C7CBB8] bg-[#E4F3D8]">
                <img src="{{ $imageUrl ?? '' }}"
                     alt="Preview posisi foto"
                     data-pos-preview
                     style="object-position: {{ $posX }}% {{ $posY }}%;"
                     class="h-full w-full object-cover {{ $imageUrl ? '' : 'hidden' }}">
                <div data-pos-empty class="flex h-full w-full items-center justify-center p-4 text-center text-[11px] text-[#6B7F67] {{ $imageUrl ? 'hidden' : '' }}">
                    Pilih foto terlebih dahulu untuk melihat pratinjau posisi crop (4:3).
                </div>
            </div>
        </div>

        {{-- Controls: Preset & Sliders --}}
        <div class="md:col-span-7 space-y-3">
            <div class="flex flex-wrap gap-1.5">
                @foreach ([
                    ['label' => 'Atas', 'x' => 50, 'y' => 0],
                    ['label' => 'Agak Atas', 'x' => 50, 'y' => 25],
                    ['label' => 'Tengah', 'x' => 50, 'y' => 50],
                    ['label' => 'Agak Bawah', 'x' => 50, 'y' => 75],
                    ['label' => 'Bawah', 'x' => 50, 'y' => 100],
                    ['label' => 'Kiri', 'x' => 0, 'y' => 50],
                    ['label' => 'Kanan', 'x' => 100, 'y' => 50],
                ] as $preset)
                    <button type="button"
                            data-pos-preset
                            data-x="{{ $preset['x'] }}"
                            data-y="{{ $preset['y'] }}"
                            class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white hover:bg-[#1E3A2E] hover:text-white text-[#3D4337] border border-[#C7CBB8] transition cursor-pointer">
                        {{ $preset['label'] }}
                    </button>
                @endforeach
            </div>

            <div class="space-y-2">
                <label class="block text-[11px] font-semibold text-[#3D4337]">
                    Posisi Vertikal (Atas &larr; &rarr; Bawah): <span data-pos-y-val class="font-bold text-[#0F1F17]">{{ $posY }}%</span>
                    <input type="range" min="0" max="100" value="{{ $posY }}" data-pos-y
                           class="mt-1 w-full accent-[#1E3A2E] cursor-pointer">
                </label>

                <label class="block text-[11px] font-semibold text-[#3D4337]">
                    Posisi Horizontal (Kiri &larr; &rarr; Kanan): <span data-pos-x-val class="font-bold text-[#0F1F17]">{{ $posX }}%</span>
                    <input type="range" min="0" max="100" value="{{ $posX }}" data-pos-x
                           class="mt-1 w-full accent-[#1E3A2E] cursor-pointer">
                </label>
            </div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-image-position-picker]').forEach((picker) => {
        const hiddenInput = picker.querySelector('[data-pos-input]');
        const label = picker.querySelector('[data-pos-label]');
        const preview = picker.querySelector('[data-pos-preview]');
        const emptyState = picker.querySelector('[data-pos-empty]');
        const sliderX = picker.querySelector('[data-pos-x]');
        const sliderY = picker.querySelector('[data-pos-y]');
        const valX = picker.querySelector('[data-pos-x-val]');
        const valY = picker.querySelector('[data-pos-y-val]');

        function updatePosition(x, y) {
            const pos = `${x}% ${y}%`;
            hiddenInput.value = pos;
            label.textContent = pos;
            valX.textContent = `${x}%`;
            valY.textContent = `${y}%`;
            sliderX.value = x;
            sliderY.value = y;
            if (preview) {
                preview.style.objectPosition = pos;
            }
        }

        sliderX.addEventListener('input', () => updatePosition(sliderX.value, sliderY.value));
        sliderY.addEventListener('input', () => updatePosition(sliderX.value, sliderY.value));

        picker.querySelectorAll('[data-pos-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                updatePosition(btn.getAttribute('data-x'), btn.getAttribute('data-y'));
            });
        });

        const fileInput = document.getElementById(@json($fileInputId));
        if (fileInput) {
            fileInput.addEventListener('change', (e) => {
                const file = e.target.files && e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    preview.src = ev.target.result;
                    preview.classList.remove('hidden');
                    emptyState.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        }
    });
});
</script>
@endpush
@endonce
