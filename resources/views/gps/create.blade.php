<x-layout>
    <div class="mx-auto max-w-xl px-4 py-6">
        @if (session('error'))
            <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800">{{ session('error') }}</div>
        @endif
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="bg-[#7D3C98] p-4 text-white">
                <h1 class="text-xl font-semibold">{{ $kind === 'duty' ? 'Create team-leader shift' : 'Teach now' }}</h1>
                <p class="mt-1 text-sm text-purple-100">Create a gathering for team-leaders, show the QR, and wait to teach. Students join only after Teach now.</p>
            </div>
            <form method="POST" action="{{ route('gps.store') }}" class="space-y-4 p-4">
                @csrf
                <input type="hidden" name="kind" value="{{ $kind }}">
                @if ($duty)
                    <input type="hidden" name="duty_code" value="{{ $duty->join_code }}">
                @endif
                <label class="block text-sm font-medium text-gray-700">Name
                    <input name="host_name" value="{{ old('host_name', Auth::user()->name) }}" required class="mt-1 w-full rounded border px-3 py-2">
                </label>
                <label class="block text-sm font-medium text-gray-700">ID
                    <input name="host_code" value="{{ old('host_code') }}" required maxlength="20" class="mt-1 w-full rounded border px-3 py-2">
                </label>
                @if ($kind === 'duty')
                    <label class="block text-sm font-medium text-gray-700">Day
                        <select name="day" class="mt-1 w-full rounded border px-3 py-2">
                            @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday'] as $day)
                                <option @selected(old('day') === $day)>{{ $day }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium text-gray-700">Week
                        <input name="week_no" type="number" min="1" max="20" value="{{ old('week_no', 13) }}" required class="mt-1 w-full rounded border px-3 py-2">
                    </label>
                    <label class="block text-sm font-medium text-gray-700">Time
                        <select name="slot" class="mt-1 w-full rounded border px-3 py-2">
                            @foreach (['09:00-11:00','11:00-13:00','13:00-15:00','15:00-17:00'] as $slot)
                                <option @selected(old('slot') === $slot)>{{ $slot }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="head_section" value="1" @checked(old('head_section'))>
                        I am Head team-leader for this section
                    </label>
                @else
                    <label class="block text-sm font-medium text-gray-700">Course (saved on the record, not shown as the title)
                        <input name="course_code" value="{{ old('course_code') }}" class="mt-1 w-full rounded border px-3 py-2">
                    </label>
                    <label class="block text-sm font-medium text-gray-700">Time
                        <select name="slot" class="mt-1 w-full rounded border px-3 py-2">
                            @foreach (['09:00-11:00','11:00-13:00','13:00-15:00','15:00-17:00'] as $slot)
                                <option @selected(old('slot', '09:00-11:00') === $slot)>{{ $slot }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
                <fieldset class="space-y-2 text-sm">
                    <legend class="font-medium text-gray-700">Location</legend>
                    <label class="flex items-center gap-2"><input type="radio" name="place" value="b7" checked> Building B7, 28 m</label>
                    <label class="flex items-center gap-2"><input type="radio" name="place" value="here" id="place-here"> Current location (for a demo away from B7)</label>
                    <input type="hidden" name="center_lat" id="center_lat">
                    <input type="hidden" name="center_lng" id="center_lng">
                    <p id="loc-note" class="text-xs text-gray-500"></p>
                </fieldset>
                <button class="w-full rounded bg-[#7D3C98] px-4 py-2 font-semibold text-white">Open</button>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('place-here').addEventListener('change', function () {
            const note = document.getElementById('loc-note');
            note.textContent = 'Waiting for location…';
            navigator.geolocation.getCurrentPosition(function (pos) {
                document.getElementById('center_lat').value = pos.coords.latitude;
                document.getElementById('center_lng').value = pos.coords.longitude;
                note.textContent = 'Location ready.';
            }, function () {
                note.textContent = 'Location was blocked.';
            }, { enableHighAccuracy: true });
        });
    </script>
</x-layout>
