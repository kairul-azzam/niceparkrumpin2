@if (session('success') || session('error') || session('info'))
    <div class="pointer-events-none fixed right-4 top-24 z-[60] flex w-[calc(100%-2rem)] max-w-md flex-col gap-3 sm:right-6" style="position: fixed; top: 6rem; right: 1rem; z-index: 60; width: min(28rem, calc(100vw - 2rem)); pointer-events: none;">
        @if (session('success'))
            <div data-dismissible-toast class="flash-toast flash-toast--success pointer-events-auto flex touch-pan-y select-none items-start gap-3 rounded-2xl border border-[#9DBF8E] bg-[#E4F3D8]/95 p-4 text-[#17331F] shadow-xl backdrop-blur transition-all duration-200 ease-out" style="pointer-events: auto;" role="status" aria-live="polite">
                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#2E7D32]" aria-hidden="true"></span>
                <span class="flash-toast__message min-w-0 flex-1 text-sm font-medium">{{ session('success') }}</span>
                <button type="button" data-dismiss-toast class="shrink-0 rounded-lg p-1 text-current opacity-60 transition hover:bg-black/5 hover:opacity-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current" aria-label="Tutup notifikasi">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div data-dismissible-toast class="flash-toast flash-toast--error pointer-events-auto flex touch-pan-y select-none items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/95 p-4 text-rose-900 shadow-xl backdrop-blur transition-all duration-200 ease-out" style="pointer-events: auto;" role="alert" aria-live="assertive">
                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-rose-600" aria-hidden="true"></span>
                <span class="flash-toast__message min-w-0 flex-1 text-sm font-medium">{{ session('error') }}</span>
                <button type="button" data-dismiss-toast class="shrink-0 rounded-lg p-1 text-current opacity-60 transition hover:bg-black/5 hover:opacity-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current" aria-label="Tutup notifikasi">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        @endif

        @if (session('info'))
            <div data-dismissible-toast class="flash-toast pointer-events-auto flex touch-pan-y select-none items-start gap-3 rounded-2xl border border-[#C7CBB8] bg-white/95 p-4 text-[#17331F] shadow-xl backdrop-blur transition-all duration-200 ease-out" style="pointer-events: auto;" role="status" aria-live="polite">
                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#6B7F67]" aria-hidden="true"></span>
                <span class="flash-toast__message min-w-0 flex-1 text-sm font-medium">{{ session('info') }}</span>
                <button type="button" data-dismiss-toast class="shrink-0 rounded-lg p-1 text-current opacity-60 transition hover:bg-black/5 hover:opacity-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current" aria-label="Tutup notifikasi">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
        document.querySelectorAll('[data-dismissible-toast]').forEach((toast) => {
            const closeButton = toast.querySelector('[data-dismiss-toast]');
            let startX = null;
            let isDismissing = false;

            function dismiss(direction) {
                if (isDismissing) {
                    return;
                }

                isDismissing = true;
                toast.style.transition = '';

                window.requestAnimationFrame(() => {
                    toast.style.transform = `translateX(${direction * 110}%)`;
                    toast.style.opacity = '0';
                });

                window.setTimeout(() => toast.remove(), 220);
            }

            closeButton.addEventListener('click', () => dismiss(1));

            toast.addEventListener('pointerdown', (event) => {
                if (event.button !== 0 || event.target.closest('button')) {
                    return;
                }

                startX = event.clientX;
                toast.setPointerCapture(event.pointerId);
            });

            toast.addEventListener('pointermove', (event) => {
                if (startX === null || isDismissing) {
                    return;
                }

                toast.style.transition = 'none';
                toast.style.transform = `translateX(${event.clientX - startX}px)`;
            });

            toast.addEventListener('pointerup', (event) => {
                if (startX === null) {
                    return;
                }

                const distance = event.clientX - startX;
                startX = null;

                if (Math.abs(distance) >= Math.max(64, toast.offsetWidth * 0.18)) {
                    dismiss(Math.sign(distance));
                    return;
                }

                toast.style.transition = '';
                toast.style.transform = '';
            });

            toast.addEventListener('pointercancel', () => {
                startX = null;
                toast.style.transition = '';
                toast.style.transform = '';
            });
        });
        </script>
    @endpush
@endif

@if ($errors->any())
    <div class="park-shell mt-5">
        <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50/90 p-4 text-rose-900" role="alert">
            <span class="text-sm font-semibold">Terjadi beberapa kesalahan:</span>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-rose-800">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
