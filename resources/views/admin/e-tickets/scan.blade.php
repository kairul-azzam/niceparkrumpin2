@extends('layouts.admin')

@section('title', 'Scan QR Tiket')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-[#FAFAF6] p-6 rounded-2xl border border-[#C7CBB8] shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0F1F17] tracking-tight">Scan QR Code E-Ticket</h1>
            <p class="text-xs text-[#6B7F67] mt-1">
                Pindai QR Code tiket pengunjung menggunakan kamera perangkat atau unggah file gambar QR Code untuk validasi check-in di gerbang.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <label class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#F3F4EE] border border-[#C7CBB8] text-xs font-semibold text-[#3D4337] cursor-pointer select-none">
                <input type="checkbox" id="autoCheckinToggle" class="rounded border-[#C7CBB8] text-[#1E3A2E] focus:ring-[#1E3A2E]">
                <span>Otomatis Check-In saat scan</span>
            </label>
            <a href="{{ route('admin.e-tickets.index') }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold text-[#3D4337] bg-white hover:bg-[#F3F4EE] border border-[#C7CBB8] transition">
                Lihat Semua Tiket
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Pemindai Kamera & Upload File --}}
        <div class="lg:col-span-6 space-y-5">
            <div class="bg-[#FAFAF6] rounded-2xl border border-[#C7CBB8] shadow-xs overflow-hidden">
                {{-- Mode Switcher Tabs --}}
                <div class="grid grid-cols-2 border-b border-[#C7CBB8] bg-[#F3F4EE]">
                    <button type="button"
                            id="tabCameraBtn"
                            class="py-3.5 px-4 text-xs font-bold flex items-center justify-center gap-2 transition bg-[#1E3A2E] text-[#FAFAF6]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Scan Kamera</span>
                    </button>
                    <button type="button"
                            id="tabFileBtn"
                            class="py-3.5 px-4 text-xs font-bold flex items-center justify-center gap-2 transition text-[#3D4337] hover:bg-[#C7CBB8]/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Upload File QR</span>
                    </button>
                </div>

                {{-- Panel 1: Kamera --}}
                <div id="panelCamera" class="p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <select id="cameraSelect"
                                class="flex-grow px-3.5 py-2 rounded-xl text-xs bg-white border border-[#C7CBB8] text-[#0F1F17] focus:outline-none focus:ring-2 focus:ring-[#1E3A2E]">
                            <option value="">Mendeteksi kamera...</option>
                        </select>
                        <button type="button"
                                id="startCameraBtn"
                                class="px-4 py-2 rounded-xl text-xs font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition cursor-pointer whitespace-nowrap">
                            Mulai Kamera
                        </button>
                        <button type="button"
                                id="stopCameraBtn"
                                class="hidden px-4 py-2 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition cursor-pointer whitespace-nowrap">
                            Hentikan
                        </button>
                    </div>

                    <div id="cameraStatus" class="hidden p-3 rounded-xl text-xs bg-amber-50 text-amber-800 border border-amber-200"></div>

                    <div class="relative rounded-2xl overflow-hidden bg-[#0F1F17] border border-[#C7CBB8] min-h-[280px] flex items-center justify-center">
                        <div id="qr-reader" class="w-full"></div>
                        <div id="cameraPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-center p-6 text-[#C7CBB8]">
                            <svg class="w-12 h-12 mb-3 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <p class="text-xs font-semibold text-[#FAFAF6]">Kamera belum aktif</p>
                            <p class="text-[11px] text-[#C7CBB8]/80 mt-1">Klik "Mulai Kamera" lalu arahkan ke QR Code tiket.</p>
                        </div>
                    </div>
                </div>

                {{-- Panel 2: Upload File QR Code --}}
                <div id="panelFile" class="hidden p-5 space-y-4">
                    <label id="fileDropZone"
                           for="qrFileInput"
                           class="flex flex-col items-center justify-center p-8 rounded-2xl border-2 border-dashed border-[#C7CBB8] bg-[#F3F4EE] hover:bg-[#C7CBB8]/25 transition cursor-pointer text-center">
                        <svg class="w-10 h-10 text-[#1E3A2E] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span class="text-xs font-bold text-[#0F1F17]">Pilih atau Seret File Gambar QR Code</span>
                        <span class="text-[11px] text-[#6B7F67] mt-1">Mendukung format PNG, JPG, JPEG, WEBP</span>
                        <input id="qrFileInput" type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="hidden">
                    </label>

                    <div id="filePreviewBox" class="hidden p-4 rounded-2xl bg-white border border-[#C7CBB8] flex items-center gap-4">
                        <img id="filePreviewImg" src="" alt="Preview QR" class="w-20 h-20 object-contain rounded-xl border border-[#C7CBB8] bg-[#F3F4EE] p-1">
                        <div class="min-w-0 flex-grow">
                            <div id="filePreviewName" class="text-xs font-bold text-[#0F1F17] truncate"></div>
                            <div id="fileScanStatus" class="text-[11px] text-[#6B7F67] mt-1">Memproses gambar QR Code...</div>
                        </div>
                    </div>

                    {{-- Container tersembunyi khusus instance scanner file --}}
                    <div id="qr-file-reader" class="hidden"></div>
                </div>

                {{-- Input Manual Fallback --}}
                <div class="px-5 pb-5 pt-2 border-t border-[#C7CBB8]/60 bg-[#FAFAF6]">
                    <form id="manualLookupForm" class="flex gap-2">
                        <input type="text"
                               id="manualCodeInput"
                               placeholder="Atau ketik kode tiket manual (misal: NPR-XXXXXXXXXX)"
                               class="flex-grow px-3.5 py-2.5 rounded-xl text-xs font-mono uppercase bg-white border border-[#C7CBB8] text-[#0F1F17] focus:outline-none focus:ring-2 focus:ring-[#1E3A2E]">
                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition cursor-pointer whitespace-nowrap">
                            Cek Kode
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Hasil Validasi & Riwayat Scan --}}
        <div class="lg:col-span-6 space-y-5">
            {{-- Kartu Hasil Scan --}}
            <div id="scanResultCard" class="bg-[#FAFAF6] rounded-2xl border border-[#C7CBB8] shadow-xs p-6">
                <div id="resultEmpty" class="py-10 text-center space-y-2">
                    <div class="w-12 h-12 rounded-2xl bg-[#F3F4EE] border border-[#C7CBB8] mx-auto flex items-center justify-center text-[#1E3A2E]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-sm font-bold text-[#0F1F17]">Menunggu Pemindaian Tiket</h2>
                    <p class="text-xs text-[#6B7F67] max-w-sm mx-auto">
                        Hasil verifikasi kode QR akan tampil di sini beserta status keaktifan, jadwal kunjungan, dan tombol check-in.
                    </p>
                </div>

                <div id="resultLoading" class="hidden py-10 text-center space-y-2">
                    <div class="text-xs font-bold text-[#1E3A2E] animate-pulse">Memeriksa keabsahan tiket...</div>
                </div>

                <div id="resultError" class="hidden p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1.5">
                    <div class="text-xs font-black uppercase tracking-wider">Validasi Gagal</div>
                    <p id="resultErrorMessage" class="text-sm font-semibold"></p>
                </div>

                <div id="resultSuccessBanner" class="hidden mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold"></div>

                <div id="resultTicket" class="hidden space-y-5">
                    <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-[#C7CBB8]/70">
                        <div>
                            <span id="resTypeLabel" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#C7CBB8]/40 text-[#1E3A2E] border border-[#C7CBB8]"></span>
                            <div id="resTicketCode" class="font-mono text-2xl font-black text-[#0F1F17] tracking-wider mt-1"></div>
                            <div id="resReference" class="text-[11px] font-mono text-[#6B7F67]"></div>
                        </div>
                        <span id="resStatusBadge" class="px-3.5 py-1.5 rounded-full text-xs font-bold"></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-[#6B7F67] tracking-wider block">Pemegang Tiket / Sekolah</span>
                            <div id="resHolderName" class="text-sm font-bold text-[#0F1F17] mt-0.5"></div>
                            <div id="resResponsiblePerson" class="text-[11px] text-[#6B7F67]"></div>
                        </div>

                        <div>
                            <span class="text-[10px] uppercase font-bold text-[#6B7F67] tracking-wider block">Jadwal Kunjungan</span>
                            <div id="resVisitDate" class="text-sm font-extrabold text-[#1E3A2E] mt-0.5"></div>
                            <div id="resVisitNote" class="text-[11px] mt-0.5"></div>
                        </div>

                        <div class="sm:col-span-2">
                            <span class="text-[10px] uppercase font-bold text-[#6B7F67] tracking-wider block">Rincian Tiket</span>
                            <ul id="resItems" class="mt-1 space-y-1 font-semibold text-[#0F1F17]"></ul>
                        </div>

                        <div>
                            <span class="text-[10px] uppercase font-bold text-[#6B7F67] tracking-wider block">Diterbitkan Pada</span>
                            <div id="resIssuedAt" class="text-xs font-medium text-[#3D4337] mt-0.5"></div>
                        </div>
                    </div>

                    <div id="resActionArea" class="pt-4 border-t border-[#C7CBB8]/70">
                        <button type="button"
                                id="checkinBtn"
                                class="w-full py-3 px-5 rounded-xl text-sm font-bold text-[#FAFAF6] bg-[#1E3A2E] hover:bg-[#3E5A3F] transition cursor-pointer">
                            ✓ Validasi &amp; Check-In Masuk
                        </button>
                    </div>
                </div>
            </div>

            {{-- Riwayat Scan Sesi Ini --}}
            <div class="bg-[#FAFAF6] rounded-2xl border border-[#C7CBB8] shadow-xs p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#6B7F67]">Riwayat Scan Sesi Ini</h3>
                    <span id="historyCount" class="text-[11px] font-semibold text-[#6B7F67]">0 tiket</span>
                </div>
                <div id="scanHistoryList" class="space-y-2 text-xs text-[#6B7F67]">
                    <p class="text-[11px] italic">Belum ada aktivitas scan pada sesi ini.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const lookupUrl = @json(route('admin.e-tickets.scan.lookup'));
    const checkinUrl = @json(route('admin.e-tickets.scan.checkin'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Elements
    const tabCameraBtn = document.getElementById('tabCameraBtn');
    const tabFileBtn = document.getElementById('tabFileBtn');
    const panelCamera = document.getElementById('panelCamera');
    const panelFile = document.getElementById('panelFile');

    const cameraSelect = document.getElementById('cameraSelect');
    const startCameraBtn = document.getElementById('startCameraBtn');
    const stopCameraBtn = document.getElementById('stopCameraBtn');
    const cameraStatus = document.getElementById('cameraStatus');
    const cameraPlaceholder = document.getElementById('cameraPlaceholder');

    const fileDropZone = document.getElementById('fileDropZone');
    const qrFileInput = document.getElementById('qrFileInput');
    const filePreviewBox = document.getElementById('filePreviewBox');
    const filePreviewImg = document.getElementById('filePreviewImg');
    const filePreviewName = document.getElementById('filePreviewName');
    const fileScanStatus = document.getElementById('fileScanStatus');

    const manualLookupForm = document.getElementById('manualLookupForm');
    const manualCodeInput = document.getElementById('manualCodeInput');
    const autoCheckinToggle = document.getElementById('autoCheckinToggle');

    const resultEmpty = document.getElementById('resultEmpty');
    const resultLoading = document.getElementById('resultLoading');
    const resultError = document.getElementById('resultError');
    const resultErrorMessage = document.getElementById('resultErrorMessage');
    const resultSuccessBanner = document.getElementById('resultSuccessBanner');
    const resultTicket = document.getElementById('resultTicket');
    const checkinBtn = document.getElementById('checkinBtn');
    const resActionArea = document.getElementById('resActionArea');

    const scanHistoryList = document.getElementById('scanHistoryList');
    const historyCount = document.getElementById('historyCount');

    let cameraScanner = null;
    let isCameraRunning = false;
    let currentTicketCode = null;
    let lastScannedCode = null;
    let lastScannedAt = 0;
    const scanHistory = [];

    // Tab switching
    function switchTab(mode) {
        if (mode === 'camera') {
            panelCamera.classList.remove('hidden');
            panelFile.classList.add('hidden');
            tabCameraBtn.classList.add('bg-[#1E3A2E]', 'text-[#FAFAF6]');
            tabCameraBtn.classList.remove('text-[#3D4337]', 'hover:bg-[#C7CBB8]/30');
            tabFileBtn.classList.remove('bg-[#1E3A2E]', 'text-[#FAFAF6]');
            tabFileBtn.classList.add('text-[#3D4337]', 'hover:bg-[#C7CBB8]/30');
        } else {
            stopCamera();
            panelFile.classList.remove('hidden');
            panelCamera.classList.add('hidden');
            tabFileBtn.classList.add('bg-[#1E3A2E]', 'text-[#FAFAF6]');
            tabFileBtn.classList.remove('text-[#3D4337]', 'hover:bg-[#C7CBB8]/30');
            tabCameraBtn.classList.remove('bg-[#1E3A2E]', 'text-[#FAFAF6]');
            tabCameraBtn.classList.add('text-[#3D4337]', 'hover:bg-[#C7CBB8]/30');
        }
    }

    tabCameraBtn.addEventListener('click', () => switchTab('camera'));
    tabFileBtn.addEventListener('click', () => switchTab('file'));

    // Load available cameras
    async function loadCameras() {
        if (!window.Html5Qrcode) return;
        try {
            const devices = await window.Html5Qrcode.getCameras();
            cameraSelect.innerHTML = '';
            if (devices && devices.length > 0) {
                devices.forEach((device, idx) => {
                    const opt = document.createElement('option');
                    opt.value = device.id;
                    opt.textContent = device.label || `Kamera ${idx + 1}`;
                    cameraSelect.appendChild(opt);
                });
            } else {
                cameraSelect.innerHTML = '<option value="">Tidak ada kamera terdeteksi</option>';
            }
        } catch (err) {
            cameraSelect.innerHTML = '<option value="">Izin kamera diperlukan</option>';
        }
    }
    loadCameras();

    async function startCamera() {
        if (isCameraRunning || !window.Html5Qrcode) return;
        cameraStatus.classList.add('hidden');

        try {
            if (!cameraScanner) {
                cameraScanner = new window.Html5Qrcode('qr-reader');
            }

            const selectedId = cameraSelect.value;
            const config = { fps: 10, qrbox: { width: 230, height: 230 } };
            const cameraConfig = selectedId ? selectedId : { facingMode: 'environment' };

            await cameraScanner.start(
                cameraConfig,
                config,
                (decodedText) => {
                    const now = Date.now();
                    const cleanCode = decodedText.trim().toUpperCase();
                    if (cleanCode === lastScannedCode && (now - lastScannedAt) < 2500) {
                        return;
                    }
                    lastScannedCode = cleanCode;
                    lastScannedAt = now;
                    handleDecodedCode(cleanCode);
                },
                () => {}
            );

            isCameraRunning = true;
            cameraPlaceholder.classList.add('hidden');
            startCameraBtn.classList.add('hidden');
            stopCameraBtn.classList.remove('hidden');
            await loadCameras();
        } catch (err) {
            cameraStatus.textContent = 'Gagal mengakses kamera. Pastikan izin kamera diaktifkan dan akses melalui HTTPS atau localhost, atau gunakan tab "Upload File QR".';
            cameraStatus.classList.remove('hidden');
        }
    }

    async function stopCamera() {
        if (!isCameraRunning || !cameraScanner) return;
        try {
            await cameraScanner.stop();
        } catch (err) {
            // ignore
        }
        isCameraRunning = false;
        cameraPlaceholder.classList.remove('hidden');
        stopCameraBtn.classList.add('hidden');
        startCameraBtn.classList.remove('hidden');
    }

    startCameraBtn.addEventListener('click', startCamera);
    stopCameraBtn.addEventListener('click', stopCamera);

    // File upload & drag-drop
    async function processQrFile(file) {
        if (!file || !window.Html5Qrcode) return;

        filePreviewBox.classList.remove('hidden');
        filePreviewName.textContent = file.name;
        fileScanStatus.textContent = 'Memindai QR Code dari file...';
        fileScanStatus.className = 'text-[11px] text-[#6B7F67] mt-1';

        const reader = new FileReader();
        reader.onload = (e) => {
            filePreviewImg.src = e.target.result;
        };
        reader.readAsDataURL(file);

        try {
            const fileScanner = new window.Html5Qrcode('qr-file-reader');
            const decodedText = await fileScanner.scanFile(file, false);
            fileScanner.clear();

            const cleanCode = decodedText.trim().toUpperCase();
            fileScanStatus.textContent = `QR terbaca: ${cleanCode}`;
            fileScanStatus.className = 'text-[11px] font-bold text-emerald-700 mt-1';
            await handleDecodedCode(cleanCode);
        } catch (err) {
            fileScanStatus.textContent = 'QR Code tidak ditemukan atau tidak terbaca pada gambar ini.';
            fileScanStatus.className = 'text-[11px] font-bold text-rose-600 mt-1';
            showError('QR Code tidak terbaca dari file gambar yang diunggah. Pastikan gambar jelas dan tidak terpotong.');
        }
    }

    qrFileInput.addEventListener('change', (e) => {
        if (e.target.files && e.target.files[0]) {
            processQrFile(e.target.files[0]);
            e.target.value = '';
        }
    });

    fileDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        fileDropZone.classList.add('border-[#1E3A2E]', 'bg-[#C7CBB8]/30');
    });
    fileDropZone.addEventListener('dragleave', () => {
        fileDropZone.classList.remove('border-[#1E3A2E]', 'bg-[#C7CBB8]/30');
    });
    fileDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        fileDropZone.classList.remove('border-[#1E3A2E]', 'bg-[#C7CBB8]/30');
        if (e.dataTransfer.files && e.dataTransfer.files[0]) {
            processQrFile(e.dataTransfer.files[0]);
        }
    });

    // Manual form
    manualLookupForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const code = manualCodeInput.value.trim().toUpperCase();
        if (code) {
            handleDecodedCode(code);
        }
    });

    // Lookup & Check-in handlers
    async function handleDecodedCode(code) {
        showLoading();
        try {
            const res = await fetch(lookupUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ ticket_code: code }),
            });

            const data = await res.json();
            if (!res.ok || !data.found) {
                showError(data.message || `Tiket ${code} tidak ditemukan.`);
                addHistory(code, 'not_found', 'Tidak ditemukan');
                return;
            }

            renderTicket(data.ticket);

            if (autoCheckinToggle.checked && data.ticket.status === 'active') {
                await performCheckin(data.ticket.ticket_code);
            } else {
                addHistory(data.ticket.ticket_code, data.ticket.status, 'Dipindai');
            }
        } catch (err) {
            showError('Terjadi kesalahan jaringan saat memeriksa tiket.');
        }
    }

    async function performCheckin(code) {
        checkinBtn.disabled = true;
        checkinBtn.textContent = 'Memproses Check-In...';

        try {
            const res = await fetch(checkinUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ ticket_code: code }),
            });

            const data = await res.json();
            if (data.ticket) {
                renderTicket(data.ticket);
            }

            if (res.ok && data.success) {
                resultSuccessBanner.textContent = data.message;
                resultSuccessBanner.classList.remove('hidden');
                addHistory(code, 'used', 'Check-in berhasil');
            } else {
                showError(data.message || 'Gagal melakukan check-in.');
                addHistory(code, data.ticket?.status || 'error', data.message || 'Gagal check-in');
            }
        } catch (err) {
            showError('Terjadi kesalahan jaringan saat check-in.');
        } finally {
            checkinBtn.disabled = false;
            checkinBtn.textContent = '✓ Validasi & Check-In Masuk';
        }
    }

    checkinBtn.addEventListener('click', () => {
        if (currentTicketCode) {
            performCheckin(currentTicketCode);
        }
    });

    function showLoading() {
        resultEmpty.classList.add('hidden');
        resultError.classList.add('hidden');
        resultSuccessBanner.classList.add('hidden');
        resultTicket.classList.add('hidden');
        resultLoading.classList.remove('hidden');
    }

    function showError(message) {
        resultEmpty.classList.add('hidden');
        resultLoading.classList.add('hidden');
        resultSuccessBanner.classList.add('hidden');
        resultError.classList.remove('hidden');
        resultErrorMessage.textContent = message;
    }

    function renderTicket(ticket) {
        currentTicketCode = ticket.ticket_code;
        resultEmpty.classList.add('hidden');
        resultLoading.classList.add('hidden');
        resultError.classList.add('hidden');
        resultSuccessBanner.classList.add('hidden');
        resultTicket.classList.remove('hidden');

        document.getElementById('resTypeLabel').textContent = ticket.type_label;
        document.getElementById('resTicketCode').textContent = ticket.ticket_code;
        document.getElementById('resReference').textContent = `Ref: ${ticket.reference}`;
        document.getElementById('resHolderName').textContent = ticket.holder_name;

        const pjEl = document.getElementById('resResponsiblePerson');
        pjEl.textContent = ticket.responsible_person ? `PJ: ${ticket.responsible_person}` : '';

        document.getElementById('resVisitDate').textContent = ticket.visit_date_label;
        const visitNoteEl = document.getElementById('resVisitNote');
        if (ticket.is_visit_today) {
            visitNoteEl.textContent = '● Kunjungan Hari Ini';
            visitNoteEl.className = 'text-[11px] font-bold text-emerald-700 mt-0.5';
        } else if (ticket.is_visit_past) {
            visitNoteEl.textContent = '⚠ Tanggal kunjungan sudah terlewat';
            visitNoteEl.className = 'text-[11px] font-bold text-amber-700 mt-0.5';
        } else {
            visitNoteEl.textContent = 'Jadwal kunjungan mendatang';
            visitNoteEl.className = 'text-[11px] text-[#6B7F67] mt-0.5';
        }

        const itemsEl = document.getElementById('resItems');
        itemsEl.innerHTML = '';
        (ticket.items || []).forEach((item) => {
            const li = document.createElement('li');
            li.textContent = `• ${item}`;
            itemsEl.appendChild(li);
        });

        document.getElementById('resIssuedAt').textContent = ticket.issued_at;

        const badge = document.getElementById('resStatusBadge');
        if (ticket.status === 'active') {
            badge.textContent = '● AKTIF (SIAP MASUK)';
            badge.className = 'px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200';
            resActionArea.classList.remove('hidden');
        } else if (ticket.status === 'used') {
            badge.textContent = '✓ SUDAH DIGUNAKAN';
            badge.className = 'px-3.5 py-1.5 rounded-full text-xs font-bold bg-stone-200 text-stone-700 border border-stone-300';
            resActionArea.classList.add('hidden');
        } else {
            badge.textContent = '✕ DIBATALKAN';
            badge.className = 'px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200';
            resActionArea.classList.add('hidden');
        }
    }

    function addHistory(code, status, note) {
        const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        scanHistory.unshift({ code, status, note, time });
        if (scanHistory.length > 10) scanHistory.pop();

        historyCount.textContent = `${scanHistory.length} tiket`;
        scanHistoryList.innerHTML = '';

        scanHistory.forEach((entry) => {
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between p-2.5 rounded-xl bg-white border border-[#C7CBB8]/70';
            const badgeColor = entry.status === 'used'
                ? 'text-emerald-700'
                : (entry.status === 'active' ? 'text-[#1E3A2E]' : 'text-rose-600');

            row.innerHTML = `
                <div>
                    <span class="font-mono font-bold text-[#0F1F17]">${entry.code}</span>
                    <span class="ml-2 text-[11px] font-semibold ${badgeColor}">${entry.note}</span>
                </div>
                <span class="text-[10px] text-[#6B7F67]">${entry.time}</span>
            `;
            scanHistoryList.appendChild(row);
        });
    }
});
</script>
@endpush
