<x-layout>
    <div id="stay-warning" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="max-w-md rounded-lg bg-white p-5 shadow">
            <h2 class="text-lg font-semibold text-[#7D3C98]">Stay on this page</h2>
            <p class="mt-2 text-sm text-gray-700">Locking the phone or leaving this page ends your attendance after one minute.</p>
            <button id="stay-ok" type="button" class="mt-4 w-full rounded bg-[#7D3C98] px-4 py-2 font-semibold text-white">I will stay</button>
        </div>
    </div>
    <div class="mx-auto grid max-w-5xl gap-4 px-4 py-6 lg:grid-cols-2">
        <div>
            @if (session('success'))
                <div class="mb-3 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-3 rounded bg-red-100 p-3 text-red-800">{{ session('error') }}</div>
            @endif
            <div id="gps-denied" class="mb-3 hidden rounded bg-red-100 p-3 text-sm text-red-800"></div>
            <div class="rounded-lg bg-white p-4 shadow">
                <p class="text-sm text-[#7D3C98]">{{ $session->kind === 'duty' ? 'Team-leader shift' : $session->title }}</p>
                <h1 class="text-3xl font-bold">{{ $session->kind === 'duty' ? 'Team-leader shift' : $session->title }}</h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $session->place === 'b7' ? 'Building B7' : 'Current location' }}
                    · {{ $session->radius_m }} m
                    @if ($session->week_no) · W{{ $session->week_no }} @endif
                    @if ($session->planned_in) · {{ $session->planned_in }}–{{ $session->planned_out }} @endif
                </p>
                <p class="mt-3 text-3xl tracking-widest">{{ $session->join_code }}</p>
                <p class="text-xs text-gray-500">{{ $session->kind === 'duty' ? 'Team-leader code' : 'Class code' }}</p>
                <canvas id="qr" class="mt-2"></canvas>
                <a href="{{ url('/gps/'.$session->join_code) }}" target="_blank" rel="noopener" class="mt-2 block break-all text-xs text-[#7D3C98] underline">{{ url('/gps/'.$session->join_code) }}</a>
                <p class="mt-1 text-xs text-gray-500">{{ $session->kind === 'duty' ? 'Team leaders open this link, or type this code on their home page.' : 'Students open this link, or type this code on their home page.' }}</p>
                @if ($linked)
                    <div class="mt-3 border-t pt-3">
                        <p class="text-lg font-semibold tracking-widest">{{ $linked->join_code }}</p>
                        <p class="text-xs text-gray-500">Student class code</p>
                        <a href="{{ url('/gps/'.$linked->join_code) }}" target="_blank" rel="noopener" class="mt-1 block break-all text-xs text-[#7D3C98] underline">{{ url('/gps/'.$linked->join_code) }}</a>
                        <p class="mt-1 text-xs text-gray-500">Students open this link, or type this code on their home page.</p>
                    </div>
                @endif
            </div>
            <div id="map" class="mt-4 h-72 overflow-hidden rounded-lg border"></div>
            @if ($session->isOpen() && ! $me && Auth::user()->role === 'student' && $session->kind === 'duty')
                <p class="mt-3 rounded bg-amber-50 p-3 text-sm text-amber-800">Students cannot join a team-leader shift. Scan the class QR after the teacher presses Teach now.</p>
            @elseif ($session->isOpen() && ! $me && Auth::user()->role === 'student')
                <form method="POST" action="{{ route('gps.join', $session->join_code) }}" class="mt-3 space-y-3 rounded-lg bg-white p-4 shadow">
                    @csrf
                    <p class="font-semibold">Join</p>
                    <p class="text-sm text-gray-600">{{ Auth::user()->name }}</p>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <label class="rounded border p-2"><input type="radio" name="origin" value="thai" required> Thai</label>
                        <label class="rounded border p-2"><input type="radio" name="origin" value="non-thai"> Non-Thai</label>
                    </div>
                    <button class="w-full rounded bg-[#7D3C98] px-4 py-2 font-semibold text-white">Join</button>
                </form>
            @elseif ($session->isOpen() && ! $me)
                <form method="POST" action="{{ route('gps.join', $session->join_code) }}" class="mt-3">
                    @csrf
                    <button class="rounded bg-[#7D3C98] px-4 py-2 font-semibold text-white">Check in</button>
                </form>
            @endif
        </div>
        <div class="rounded-lg bg-white p-4 shadow">
            <h2 class="text-xl font-semibold">{{ $session->status === 'ended' ? 'Receipt' : 'Who is here' }}</h2>
            <ul class="mt-2 divide-y">
                @forelse ($session->presences as $person)
                    @php
                        $teaching = $session->kind === 'duty' && in_array($person->duty, ['called', 'teaching'], true);
                    @endphp
                    <li class="flex items-center justify-between py-3 {{ $teaching ? 'opacity-60' : '' }}">
                        <div>
                            <p class="font-medium">{{ $person->display_name }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $person->role === 'head' ? 'Head team-leader' : str_replace('team_leader', 'team-leader', $person->role) }}
                                @if ($person->student_code) · {{ $person->student_code }} @endif
                                · In {{ optional($person->checked_in_at)->format('H:i') }}
                            </p>
                        </div>
                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $person->status === 'present' ? 'bg-green-100 text-green-700' : ($person->status === 'weak' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                            {{ $teaching ? 'Teaching' : ($person->status === 'present' ? 'In the room' : ($person->status === 'weak' ? 'Weak connection' : 'Absent')) }}
                        </span>
                    </li>
                @empty
                    <li class="py-3 text-sm text-gray-500">Nobody yet.</li>
                @endforelse
            </ul>
            @if ($session->kind === 'duty' && $session->isOpen() && $me && in_array(Auth::user()->role, ['team_leader', 'mentor', 'admin']))
                <a href="{{ route('gps.create', ['duty' => $session->join_code]) }}" class="mt-3 inline-flex rounded bg-[#7D3C98] px-4 py-2 font-semibold text-white">Teach now</a>
            @endif
            @if ($canManage && $session->isOpen())
                <form method="POST" action="{{ route('gps.end', $session->join_code) }}" class="mt-3" onsubmit="return confirm('End this session?')">
                    @csrf
                    <button class="rounded border border-red-600 px-4 py-2 text-sm font-semibold text-red-700">End session</button>
                </form>
            @endif
            @if (in_array(Auth::user()->role, ['admin', 'team_leader', 'mentor']))
                <a href="{{ route('gps.export', $session->join_code) }}" class="mt-3 inline-flex text-sm font-semibold text-[#7D3C98]">Export CSV</a>
            @endif
        </div>
    </div>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <script>
        document.getElementById('stay-ok').addEventListener('click', function () {
            document.getElementById('stay-warning').remove();
        });
        const joinUrl = @json(url('/gps/'.$session->join_code));
        if (window.QRCode) {
            QRCode.toCanvas(document.getElementById('qr'), joinUrl, { width: 180 });
        }
        const map = L.map('map').setView([{{ $session->center_lat }}, {{ $session->center_lng }}], 18);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
        L.circle([{{ $session->center_lat }}, {{ $session->center_lng }}], { radius: {{ $session->radius_m }}, color: '#7D3C98' }).addTo(map);
        @foreach ($session->presences as $person)
            @if ($person->lat && $person->lng)
                L.circleMarker([{{ $person->lat }}, {{ $person->lng }}], { radius: 7, color: '{{ $person->status === 'absent' ? '#b91c1c' : '#15803d' }}' }).addTo(map).bindTooltip(@json($person->display_name));
            @endif
        @endforeach
        @if ($me && $session->isOpen())
            const deniedBox = document.getElementById('gps-denied');
            function showDenied(text) {
                deniedBox.textContent = text;
                deniedBox.classList.remove('hidden');
            }
            function ping(pos) {
                fetch(@json(route('gps.ping', $session->join_code)), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
                    body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude, accuracy: pos.coords.accuracy })
                }).then(function (res) { return res.json(); }).then(function (data) {
                    if (data && data.open === false) window.location.reload();
                });
            }
            function onGpsError(err) {
                const blocked = err && err.code === 1;
                showDenied(blocked
                    ? 'Location was blocked. Allow location in the phone settings, then refresh. Without location this page becomes Absent after one minute.'
                    : 'Location failed. Refresh the page and allow location.');
                fetch(@json(route('gps.ping', $session->join_code)), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
                    body: JSON.stringify({ denied: true })
                });
            }
            if (!navigator.geolocation) {
                showDenied('This phone cannot share location, so attendance cannot be verified.');
            } else {
                navigator.geolocation.watchPosition(ping, onGpsError, { enableHighAccuracy: true, maximumAge: 5000 });
            }
        @endif
    </script>
</x-layout>
