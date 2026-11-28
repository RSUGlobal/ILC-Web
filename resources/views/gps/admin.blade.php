<x-layout>
    <div class="mx-auto max-w-5xl px-4 py-6">
        <h1 class="mb-4 text-2xl font-bold text-[#7D3C98]">GPS attendance</h1>
        <p class="mb-4 text-sm text-gray-600">Live classes and team-leader shifts. The CSV upload on the old attendance page is unchanged.</p>
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full text-sm">
                <thead class="bg-purple-50 text-left text-[#7D3C98]">
                    <tr>
                        <th class="px-3 py-2">Session</th>
                        <th class="px-3 py-2">When</th>
                        <th class="px-3 py-2">People</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sessions as $session)
                        <tr class="border-t">
                            <td class="px-3 py-2">{{ $session->title }} <span class="text-gray-400">{{ $session->join_code }}</span></td>
                            <td class="px-3 py-2">{{ $session->day }} {{ $session->planned_in }} @if($session->week_no) W{{ $session->week_no }} @endif</td>
                            <td class="px-3 py-2">{{ $session->presences_count }}</td>
                            <td class="px-3 py-2">{{ $session->status }}</td>
                            <td class="px-3 py-2 text-right">
                                <a class="text-[#7D3C98]" href="{{ route('gps.show', $session->join_code) }}">Open</a>
                                ·
                                <a class="text-[#7D3C98]" href="{{ route('gps.export', $session->join_code) }}">CSV</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-4 text-gray-500">No GPS sessions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
