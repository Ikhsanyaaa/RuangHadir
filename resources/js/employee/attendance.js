// ============================================================
// RuangHadir — Attendance flow (GPS verification + selfie + submit)
// Real browser Geolocation + MediaDevices. No simulated success.
// ============================================================

function haversineMeters(lat1, lon1, lat2, lon2) {
    const R = 6371000;
    const toRad = (d) => (d * Math.PI) / 180;
    const dLat = toRad(lat2 - lat1);
    const dLon = toRad(lon2 - lon1);
    const a =
        Math.sin(dLat / 2) ** 2 +
        Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function setStep(root, n, state) {
    const pill = root.querySelector(`#step${n}-pill`);
    const icon = root.querySelector(`#step${n}-icon`);
    if (!pill || !icon) return;
    if (state === 'done') {
        pill.classList.add('step-pill-active');
        pill.classList.remove('step-pill-idle');
        icon.textContent = 'check_circle';
        icon.className = 'material-symbols-outlined text-success';
    } else if (state === 'active') {
        pill.classList.add('step-pill-active');
        pill.classList.remove('step-pill-idle');
        icon.textContent = 'progress_activity';
        icon.className = 'material-symbols-outlined text-primary';
    }
}

async function initAttendance() {
    const root = document.getElementById('attendance-app');
    if (!root) return;

    const cfg = {
        submitUrl: root.dataset.submitUrl,
        type: root.dataset.type,
        locLat: parseFloat(root.dataset.lat),
        locLng: parseFloat(root.dataset.lng),
        radius: parseFloat(root.dataset.radius),
        maxAccuracy: parseFloat(root.dataset.maxAccuracy),
        locationName: root.dataset.location,
        csrf: root.dataset.csrf,
    };

    const $ = (sel) => root.querySelector(sel);
    const state = { coords: null, lng: null, accuracy: null, distance: null, selfieBlob: null, idempotency: null };

    // ---- Live clock (display only; server time is authoritative) ----
    const clock = $('#live-clock');
    function tick() {
        if (!clock) return;
        const now = new Date();
        clock.textContent = now.toLocaleTimeString('id-ID', {
            hour: '2-digit', minute: '2-digit', second: '2-digit', timeZone: 'Asia/Makassar',
        }) + ' WITA';
    }
    tick();
    setInterval(tick, 1000);

    // ---- STEP 1: GPS ----
    const gpsBtn = $('#gps-fetch-btn');
    const gpsBadge = $('#gps-status-badge');
    const gpsStatusText = $('#gps-status-text');
    const gpsCoords = $('#gps-coords');
    const gpsAccuracy = $('#gps-accuracy');
    const gpsError = $('#gps-error-alert');

    function gpsErrorShow(msg) {
        if (gpsError) {
            gpsError.querySelector('[data-gps-error-text]').textContent = msg;
            gpsError.classList.remove('hidden');
        }
        if (gpsBadge) {
            gpsBadge.className = 'badge badge-error';
            gpsStatusText.textContent = 'Gagal';
        }
        setStep(root, 1, 'idle');
    }

    function acquireGps() {
        if (!('geolocation' in navigator)) {
            gpsErrorShow('Perangkat atau browser Anda tidak mendukung GPS.');
            return;
        }
        if (gpsBtn) { gpsBtn.disabled = true; gpsBtn.querySelector('[data-btn-text]').textContent = 'Mencari lokasi...'; }
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                state.coords = pos.coords.latitude;
                state.lng = pos.coords.longitude;
                state.accuracy = pos.coords.accuracy;
                const dist = haversineMeters(state.coords, pos.coords.longitude, cfg.locLat, cfg.locLng);
                state.distance = dist;
                const withinRadius = dist <= cfg.radius;
                const accuracyOk = state.accuracy <= cfg.maxAccuracy;

                if (gpsCoords) gpsCoords.textContent = `${state.coords.toFixed(6)}, ${pos.coords.longitude.toFixed(6)}`;
                if (gpsAccuracy) {
                    gpsAccuracy.textContent = `Akurasi ±${Math.round(state.accuracy)} m • Jarak ${Math.round(dist)} m / ${cfg.radius} m`;
                    gpsAccuracy.className = 'font-label text-label-md tabular-nums ' + (withinRadius && accuracyOk ? 'text-success' : 'text-error');
                }

                // Show employee position + accuracy on the map (if Maps is available)
                if (window.RuangHadirMaps && typeof window.RuangHadirMaps.setEmployeePosition === 'function') {
                    window.RuangHadirMaps.setEmployeePosition(state.coords, state.lng, state.accuracy);
                }

                if (withinRadius && accuracyOk) {
                    if (gpsBadge) { gpsBadge.className = 'badge badge-success'; gpsStatusText.textContent = 'Dalam Radius'; }
                    if (gpsError) gpsError.classList.add('hidden');
                    setStep(root, 1, 'done');
                } else if (!withinRadius) {
                    gpsErrorShow(`Lokasi di luar radius kantor (${Math.round(dist)} m). Silakan mendekat ke area kantor (maks. ${cfg.radius} m).`);
                } else {
                    gpsErrorShow(`Akurasi GPS terlalu rendah (±${Math.round(state.accuracy)} m). Maksimal ${cfg.maxAccuracy} m. Coba di area terbuka.`);
                }
                if (gpsBtn) { gpsBtn.disabled = false; gpsBtn.querySelector('[data-btn-text]').textContent = 'Ulangi Lokasi'; }
            },
            (err) => {
                const map = {
                    1: 'Izin lokasi ditolak. Aktifkan izin lokasi di browser untuk melanjutkan.',
                    2: 'Lokasi tidak tersedia. Pastikan GPS perangkat aktif.',
                    3: 'Waktu pengambilan lokasi habis. Coba lagi.',
                };
                gpsErrorShow(map[err.code] || 'Gagal mengambil lokasi.');
                if (gpsBtn) { gpsBtn.disabled = false; gpsBtn.querySelector('[data-btn-text]').textContent = 'Ulangi Lokasi'; }
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
        );
    }
    if (gpsBtn) gpsBtn.addEventListener('click', acquireGps);

    // ---- STEP 2: Selfie ----
    const video = $('#camera-preview');
    const captureBtn = $('#capture-btn');
    const retakeBtn = $('#retake-btn');
    const selfieImg = $('#selfie-preview');
    const cameraError = $('#camera-error');
    let stream = null;

    async function startCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            if (cameraError) { cameraError.querySelector('[data-camera-error-text]').textContent = 'Browser tidak mendukung kamera.'; cameraError.classList.remove('hidden'); }
            return;
        }
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
            video.srcObject = stream;
            await video.play();
            if (cameraError) cameraError.classList.add('hidden');
        } catch (err) {
            if (cameraError) {
                const msg = err.name === 'NotAllowedError'
                    ? 'Izin kamera ditolak. Aktifkan izin kamera untuk mengambil swafoto.'
                    : 'Kamera tidak dapat diakses. Pastikan kamera terhubung.';
                cameraError.querySelector('[data-camera-error-text]').textContent = msg;
                cameraError.classList.remove('hidden');
            }
        }
    }

    function stopCamera() {
        if (stream) { stream.getTracks().forEach((t) => t.stop()); stream = null; }
    }

    async function capture() {
        if (!video || !video.videoWidth) return;
        const canvas = document.createElement('canvas');
        const maxW = 1280;
        const scale = Math.min(1, maxW / video.videoWidth);
        canvas.width = video.videoWidth * scale;
        canvas.height = video.videoHeight * scale;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        let quality = 0.9;
        let blob = await new Promise((res) => canvas.toBlob(res, 'image/jpeg', quality));
        while (blob && blob.size > 2 * 1024 * 1024 && quality > 0.4) {
            quality -= 0.1;
            blob = await new Promise((res) => canvas.toBlob(res, 'image/jpeg', quality));
        }
        state.selfieBlob = blob;
        state.idempotency = (crypto.randomUUID && crypto.randomUUID()) || (Date.now() + '-' + Math.random().toString(16).slice(2));

        selfieImg.src = URL.createObjectURL(blob);
        selfieImg.classList.remove('hidden');
        video.classList.add('hidden');
        if (captureBtn) captureBtn.classList.add('hidden');
        if (retakeBtn) retakeBtn.classList.remove('hidden');
        stopCamera();
        setStep(root, 2, 'done');
    }

    if (captureBtn) captureBtn.addEventListener('click', capture);
    if (retakeBtn) retakeBtn.addEventListener('click', () => {
        state.selfieBlob = null;
        selfieImg.classList.add('hidden');
        video.classList.remove('hidden');
        if (captureBtn) captureBtn.classList.remove('hidden');
        if (retakeBtn) retakeBtn.classList.add('hidden');
        setStep(root, 2, 'idle');
        startCamera();
    });

    // Start camera when the selfie card scrolls into view (lazy, permission on user gesture)
    if (video) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => { if (e.isIntersecting) { startCamera(); io.disconnect(); } });
        }, { threshold: 0.3 });
        io.observe(video);
    }

    // ---- STEP 3: Submit ----
    const submitBtn = $('#submit-attendance-btn');
    const submitText = $('#submit-btn-text');
    const successBox = $('#submit-success');
    const errorBox = $('#submit-error');
    const serverNote = $('#server-note');

    function validateLocal() {
        if (!state.coords) { return 'Lokasi GPS belum diverifikasi. Klik "Verifikasi Lokasi" terlebih dahulu.'; }
        if (state.distance > cfg.radius) { return `Anda berada di luar radius kantor (${Math.round(state.distance)} m).`; }
        if (state.accuracy > cfg.maxAccuracy) { return `Akurasi GPS terlalu rendah (±${Math.round(state.accuracy)} m).`; }
        if (!state.selfieBlob) { return 'Swafoto belum diambil. Ambil swafoto terlebih dahulu.'; }
        return null;
    }

    async function submit() {
        if (!navigator.onLine) {
            if (errorBox) { errorBox.querySelector('[data-submit-error-text]').textContent = 'Anda sedang offline. Absensi TIDAK tercatat. Hubungkan internet lalu coba lagi.'; errorBox.classList.remove('hidden'); }
            return;
        }
        const localErr = validateLocal();
        if (localErr) {
            if (errorBox) { errorBox.querySelector('[data-submit-error-text]').textContent = localErr; errorBox.classList.remove('hidden'); }
            return;
        }
        if (errorBox) errorBox.classList.add('hidden');
        if (submitBtn) submitBtn.disabled = true;
        if (submitText) submitText.textContent = 'Mengonfirmasi ke Server...';
        setStep(root, 3, 'active');

        const fd = new FormData();
        fd.append('attendance_type', cfg.type);
        fd.append('latitude', state.coords);
        fd.append('longitude', state.lng);
        fd.append('accuracy', state.accuracy);
        fd.append('idempotency_key', state.idempotency);
        fd.append('selfie', state.selfieBlob, 'selfie.jpg');

        try {
            const res = await fetch(cfg.submitUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd,
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(data.message || 'Validasi server gagal. Periksa data Anda.');
            }
            // Success only after server confirmation
            if (successBox) {
                successBox.querySelector('[data-success-detail]').textContent = data.detail || 'Kehadiran berhasil dicatat server.';
                successBox.classList.remove('hidden');
            }
            if (serverNote) serverNote.classList.add('hidden');
            if (submitText) submitText.textContent = 'Absensi Tercatat';
            setStep(root, 3, 'done');
            if (window.Swal) {
                await window.Swal.fire({ icon: 'success', title: 'Absensi Tercatat', text: data.detail || '', confirmButtonColor: '#642F3B' });
            }
            setTimeout(() => { window.location.href = data.redirect || '/employee/dashboard'; }, 1200);
        } catch (err) {
            if (submitText) submitText.textContent = 'Kirim Absensi';
            if (submitBtn) submitBtn.disabled = false;
            setStep(root, 3, 'idle');
            if (errorBox) {
                errorBox.querySelector('[data-submit-error-text]').textContent = err.message || 'Terjadi kesalahan jaringan. Absensi tidak tercatat.';
                errorBox.classList.remove('hidden');
            }
        }
    }
    if (submitBtn) submitBtn.addEventListener('click', submit);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAttendance);
} else {
    initAttendance();
}