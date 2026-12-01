<div class="mx-auto mb-6 w-full max-w-md rounded-lg bg-white p-4 shadow">
    <h2 class="text-lg font-semibold text-[#7D3C98]">Join with a code</h2>
    <p class="mt-1 text-sm text-gray-600">{{ $hint }}</p>
    @if ($errors->has('code'))
        <p class="mt-2 text-sm text-red-700">{{ $errors->first('code') }}</p>
    @endif
    <form method="POST" action="{{ route('gps.open') }}" class="mt-3 space-y-3">
        @csrf
        <label class="block text-sm font-medium text-gray-700">Class code
            <input name="code" value="{{ old('code') }}" maxlength="6" required class="mt-1 w-full rounded border px-3 py-2 uppercase tracking-widest" placeholder="AB12CD">
        </label>
        <button class="w-full rounded bg-[#7D3C98] px-4 py-2 font-semibold text-white">Go to class</button>
    </form>
    <button type="button" id="gps-scan" class="mt-2 w-full rounded border border-[#7D3C98] px-4 py-2 text-sm font-semibold text-[#7D3C98]">Scan QR</button>
    <p id="gps-scan-note" class="mt-1 text-xs text-gray-500"></p>
    <video id="gps-scan-video" class="mt-2 hidden w-full rounded bg-black" autoplay muted playsinline></video>
</div>
<script>
    document.getElementById('gps-scan').addEventListener('click', function () {
        const note = document.getElementById('gps-scan-note');
        const video = document.getElementById('gps-scan-video');
        if (!navigator.mediaDevices || !window.BarcodeDetector) {
            note.textContent = 'This browser cannot scan a QR. Type the class code.';
            return;
        }
        note.textContent = 'Point the camera at the class QR.';
        video.classList.remove('hidden');
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } }).then(function (stream) {
            video.srcObject = stream;
            const detector = new BarcodeDetector({ formats: ['qr_code'] });
            const timer = setInterval(function () {
                detector.detect(video).then(function (found) {
                    if (!found[0]) return;
                    const match = found[0].rawValue.match(/\/gps\/([A-Za-z0-9]{6})/i) || found[0].rawValue.match(/\b([A-Za-z0-9]{6})\b/);
                    if (!match) return;
                    clearInterval(timer);
                    stream.getTracks().forEach(function (track) { track.stop(); });
                    window.location = '/gps/' + match[1].toUpperCase();
                });
            }, 400);
        }).catch(function () {
            note.textContent = 'Allow the camera, or type the class code.';
        });
    });
</script>
