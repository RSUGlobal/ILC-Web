<x-layout>
    <div class="mx-auto w-full max-w-7xl px-4 py-8">
        <div class="mb-6 flex flex-col gap-3 border-b border-gray-200 pb-4 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 lg:text-3xl">
                    Database Analytics
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Live operational metrics from users, appointments, timetables, mentors, and forms.
                </p>
            </div>

            <div class="rounded-md border border-gray-200 bg-white px-3 py-2 text-sm text-gray-500 shadow-sm">
                Updated {{ now()->format('M j, Y H:i') }}
            </div>
        </div>

        <section data-chart-slideshow class="relative mb-6 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <div data-chart-chrome class="flex flex-col gap-3 border-b border-gray-100 px-4 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Chart Slideshow</p>
                    <h2 data-chart-current-title class="mt-1 text-lg font-bold text-gray-900">
                        {{ $chartPicker[array_key_first($slideshowCharts)]['label'] ?? 'Analytics Chart' }}
                    </h2>
                    <p data-chart-counter class="mt-1 text-xs text-gray-500"></p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-chart-prev class="rounded-md border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
                        Previous
                    </button>
                    <button type="button" data-chart-next class="rounded-md border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
                        Next
                    </button>

                    <div class="relative">
                        <button type="button" data-chart-menu-toggle class="rounded-md bg-gray-900 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-800">
                            Choose Charts
                        </button>

                        <div data-chart-menu class="absolute right-0 z-20 mt-2 hidden w-72 rounded-lg border border-gray-200 bg-white shadow-lg">
                            <div class="max-h-80 overflow-y-auto p-2">
                                @foreach ($chartPicker as $key => $option)
                                    @if (isset($slideshowCharts[$key]))
                                        <label class="flex cursor-pointer items-center gap-3 rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            <input
                                                type="checkbox"
                                                value="{{ $key }}"
                                                data-chart-choice
                                                checked
                                                class="h-4 w-4 rounded border-gray-300 text-gray-900 focus:ring-gray-900"
                                            >
                                            <span>{{ $option['label'] }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div data-chart-stage class="relative min-h-[360px] overflow-hidden bg-white">
                @foreach ($slideshowCharts as $key => $chart)
                    <div
                        data-chart-slide="{{ $key }}"
                        data-chart-label="{{ $chartPicker[$key]['label'] ?? $key }}"
                        aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                        class="absolute inset-0 px-4 py-4 transition duration-300 {{ $loop->first ? 'opacity-100' : 'pointer-events-none opacity-0' }}"
                    >
                        <div data-chart-frame class="w-full">
                            {!! $chart->container() !!}
                        </div>
                    </div>
                @endforeach
            </div>

            <button
                type="button"
                data-chart-fullscreen
                aria-label="Open TV display"
                title="Full screen display"
                class="absolute bottom-3 right-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-md border border-gray-200 bg-white text-gray-700 shadow-sm hover:bg-gray-50"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 3H5a2 2 0 0 0-2 2v3"></path>
                    <path d="M21 8V5a2 2 0 0 0-2-2h-3"></path>
                    <path d="M3 16v3a2 2 0 0 0 2 2h3"></path>
                    <path d="M16 21h3a2 2 0 0 0 2-2v-3"></path>
                </svg>
            </button>

            <div data-chart-chrome data-chart-dots-bar class="flex flex-wrap items-center justify-center gap-2 border-t border-gray-100 px-4 py-3">
                @foreach ($slideshowCharts as $key => $chart)
                    <button
                        type="button"
                        data-chart-dot="{{ $key }}"
                        class="h-2.5 w-2.5 rounded-full bg-gray-300 transition hover:bg-gray-500"
                        aria-label="{{ $chartPicker[$key]['label'] ?? $key }}"
                    ></button>
                @endforeach
            </div>
        </section>

        <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="h-9 w-2 rounded-full {{ $stat['accent'] }}"></span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                {{ $stat['label'] }}
                            </p>
                            <p class="mt-1 text-2xl font-bold text-gray-900">
                                {{ number_format($stat['value']) }}
                            </p>
                            @isset($stat['meta'])
                                <p class="mt-1 text-xs text-gray-500">{{ $stat['meta'] }}</p>
                            @endisset
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="mt-6 grid gap-4 lg:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                {!! $charts['roleDistribution']->container() !!}
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm lg:col-span-2">
                {!! $charts['appointmentsByWeek']->container() !!}
            </div>
        </section>

        <section class="mt-4 grid gap-4 lg:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm lg:col-span-2">
                {!! $charts['timetableAvailability']->container() !!}
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                {!! $charts['mentorStatus']->container() !!}
            </div>
        </section>

        <section class="mt-4 grid gap-4 lg:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                {!! $charts['appointmentsByDay']->container() !!}
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                {!! $charts['appointmentsByTimeSlot']->container() !!}
            </div>
        </section>

        <section class="mt-4 grid gap-4 lg:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                {!! $charts['accountGrowth']->container() !!}
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                {!! $charts['formInventory']->container() !!}
            </div>
        </section>

        @foreach ($chartSections as $section)
            <section class="mt-6">
                <div class="mb-4 border-b border-gray-100 pb-3">
                    <h2 class="text-xl font-bold text-gray-900">{{ $section['title'] }}</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $section['description'] }}</p>
                </div>

                <div class="grid gap-4 lg:grid-cols-3">
                    @foreach ($section['charts'] as $sectionChart)
                        <div class="{{ $sectionChart['span'] ?? '' }} rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                            {!! $charts[$sectionChart['key']]->container() !!}
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        @foreach ($rolePanels as $panel)
            <section class="mt-6 rounded-lg border-l-4 {{ $panel['accent'] }} border-y border-r border-gray-200 bg-white p-4 shadow-sm">
                <div class="mb-4 flex flex-col gap-3 border-b border-gray-100 pb-4 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $panel['title'] }}</h2>
                        <p class="mt-1 text-sm text-gray-500">{{ $panel['description'] }}</p>
                    </div>

                    <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($panel['stats'] as $stat)
                            <div class="min-w-36 rounded-md border border-gray-200 bg-gray-50 px-3 py-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $stat['label'] }}</p>
                                <p class="mt-1 text-lg font-bold text-gray-900">{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-4 lg:grid-cols-{{ count($panel['charts']) === 3 ? '3' : '2' }}">
                    @foreach ($panel['charts'] as $chartKey)
                        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                            {!! $charts[$chartKey]->container() !!}
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-3 py-2">Form Type</th>
                                <th class="px-3 py-2 text-right">Forms</th>
                                <th class="px-3 py-2 text-right">Completed</th>
                                <th class="px-3 py-2 text-right">Expected</th>
                                <th class="px-3 py-2 text-right">Rate</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach ($panel['completionRows'] as $row)
                                <tr>
                                    <td class="px-3 py-3 font-medium text-gray-900">{{ $row['type'] }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['forms']) }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['completed']) }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['expected']) }}</td>
                                    <td class="px-3 py-3 text-right font-semibold text-gray-900">{{ $row['percentage'] }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach

        <section class="mt-4 grid gap-4 lg:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                {!! $charts['formCompletion']->container() !!}
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm lg:col-span-2">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Form Completion by Role</h2>
                        <p class="text-xs text-gray-500">Expected completions are role members multiplied by assigned forms.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-3 py-2">Role</th>
                                <th class="px-3 py-2 text-right">Members</th>
                                <th class="px-3 py-2 text-right">Forms</th>
                                <th class="px-3 py-2 text-right">Completed</th>
                                <th class="px-3 py-2 text-right">Expected</th>
                                <th class="px-3 py-2 text-right">Rate</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach ($formCompletionStats as $row)
                                <tr>
                                    <td class="px-3 py-3 font-medium text-gray-900">{{ $row['label'] }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['people']) }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['forms']) }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['completed']) }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['expected']) }}</td>
                                    <td class="px-3 py-3 text-right font-semibold text-gray-900">{{ $row['percentage'] }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="mt-4 grid gap-4 lg:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <div class="mb-4 border-b border-gray-100 pb-3">
                    <h2 class="text-base font-bold text-gray-900">Daily Load Detail</h2>
                    <p class="text-xs text-gray-500">Appointment utilization compared with mentor timetable capacity.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-3 py-2">Day</th>
                                <th class="px-3 py-2 text-right">Slots</th>
                                <th class="px-3 py-2 text-right">Capacity</th>
                                <th class="px-3 py-2 text-right">Appointments</th>
                                <th class="px-3 py-2 text-right">Students</th>
                                <th class="px-3 py-2 text-right">Use</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach ($dayLoadRows as $row)
                                <tr>
                                    <td class="px-3 py-3 font-medium text-gray-900">{{ $row['day'] }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['slots']) }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['capacity']) }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['appointments']) }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row['students']) }}</td>
                                    <td class="px-3 py-3 text-right font-semibold text-gray-900">{{ $row['utilization'] }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <div class="mb-4 border-b border-gray-100 pb-3">
                    <h2 class="text-base font-bold text-gray-900">Time Slot Detail</h2>
                    <p class="text-xs text-gray-500">Exact timetable slots ranked by appointment count.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-3 py-2">Time Slot</th>
                                <th class="px-3 py-2 text-right">Appointments</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($timeSlotRows as $row)
                                <tr>
                                    <td class="px-3 py-3 font-medium text-gray-900">{{ $row->time_slot }}</td>
                                    <td class="px-3 py-3 text-right font-semibold text-gray-900">{{ number_format($row->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-3 py-6 text-center text-gray-500">No appointment time slot data yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="mt-4 grid gap-4 lg:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <div class="mb-4 border-b border-gray-100 pb-3">
                    <h2 class="text-base font-bold text-gray-900">Users by Faculty</h2>
                    <p class="text-xs text-gray-500">Top faculty values recorded in user profiles.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-3 py-2">Faculty</th>
                                <th class="px-3 py-2 text-right">Users</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($facultyRows as $row)
                                <tr>
                                    <td class="px-3 py-3 font-medium text-gray-900">{{ $row->faculty }}</td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($row->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-3 py-6 text-center text-gray-500">No user data yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <div class="mb-4 border-b border-gray-100 pb-3">
                    <h2 class="text-base font-bold text-gray-900">Top Mentors by Appointments</h2>
                    <p class="text-xs text-gray-500">Mentors ranked by booked student appointments.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-3 py-2">Mentor</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2 text-right">Slots</th>
                                <th class="px-3 py-2 text-right">Appointments</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($topMentors as $mentor)
                                <tr>
                                    <td class="px-3 py-3">
                                        <div class="font-medium text-gray-900">{{ $mentor->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $mentor->mentor_id }}</div>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-700">
                                            {{ ucfirst($mentor->status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-right text-gray-700">{{ number_format($mentor->timetable_count) }}</td>
                                    <td class="px-3 py-3 text-right font-semibold text-gray-900">{{ number_format($mentor->appointment_count) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-6 text-center text-gray-500">No mentor appointment data yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    {{-- Full screen display: mode picker --}}
    <div data-tv-picker class="tv-picker" hidden>
        <div class="tv-picker-panel" role="dialog" aria-modal="true" aria-labelledby="tvPickerTitle">
            <div class="flex items-start justify-between gap-4">
                <h2 id="tvPickerTitle" class="text-xl font-bold text-gray-900">Full screen display</h2>
                <button type="button" data-tv-picker-close class="text-2xl leading-none text-gray-400 hover:text-gray-700" aria-label="Close">&times;</button>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <button type="button" data-tv-launch="command" class="tv-option">
                    <span class="block text-base font-semibold text-gray-900">All charts</span>
                    <span class="mt-1 block text-sm text-gray-500">Every selected chart on one screen, with the key totals across the top.</span>
                </button>
                <button type="button" data-tv-launch="cinema" class="tv-option">
                    <span class="block text-base font-semibold text-gray-900">Slideshow</span>
                    <span class="mt-1 block text-sm text-gray-500">One chart at a time, filling the screen and advancing automatically.</span>
                </button>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2 text-sm text-gray-600">
                <span class="mr-1">Slideshow speed</span>
                @foreach ([8, 12, 20, 30] as $seconds)
                    <button type="button" data-tv-interval="{{ $seconds }}" class="tv-interval">{{ $seconds }}s</button>
                @endforeach
            </div>

            <p class="mt-4 text-xs text-gray-500">Shows one chart for each topic. Press Esc to exit.</p>
        </div>
    </div>

    {{-- Full screen display --}}
    <div data-tv class="tv-root" data-mode="command" hidden>
        <header class="tv-header">
            <div class="tv-brand">
                <img src="/images/rsuGlobal.png" alt="">
                <div>
                    <div class="tv-brand-name">GLCC PAL Center</div>
                    <div class="tv-brand-page" data-tv-synced data-time="{{ now()->toIso8601String() }}">Database analytics</div>
                </div>
            </div>
            <div class="tv-pager">
                <div class="tv-pager-label" data-tv-page-label></div>
                <div class="tv-pager-bars" data-tv-pager-bars></div>
            </div>
            <div class="tv-clock">
                <div class="tv-time" data-tv-time></div>
                <div class="tv-date" data-tv-date></div>
            </div>
        </header>

        <section class="tv-kpis" data-tv-kpis></section>

        <main class="tv-stage">
            <div class="tv-wall" data-tv-wall></div>

            <div class="tv-cinema" data-tv-cinema>
                <div class="tv-cinema-head">
                    <div>
                        <h2 class="tv-cinema-title" data-tv-title></h2>
                        <p class="tv-cinema-sub" data-tv-sub></p>
                    </div>
                    <div class="tv-cinema-count" data-tv-count></div>
                </div>
                <div class="tv-cinema-frame" data-tv-frame></div>
                <div class="tv-progress"><span data-tv-progress></span></div>
            </div>
        </main>

        <div class="tv-controls">
            <button type="button" data-tv-action="prev" class="tv-paging">Previous</button>
            <button type="button" data-tv-action="pause" class="tv-paging">Pause</button>
            <button type="button" data-tv-action="next" class="tv-paging">Next</button>
            <button type="button" data-tv-action="switch">Switch mode</button>
            <button type="button" data-tv-action="exit" class="tv-exit">Exit</button>
        </div>
    </div>

    <style>
        .tv-picker {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: rgba(17, 24, 39, 0.5);
        }
        .tv-picker[hidden], .tv-root[hidden] { display: none; }
        .tv-picker-panel { width: min(640px, 100%); border-radius: 0.75rem; background: #fff; padding: 1.5rem; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2); }
        .tv-option { text-align: left; padding: 1rem; border: 1px solid #E5E7EB; border-radius: 0.5rem; }
        .tv-option:hover, .tv-option:focus-visible { outline: none; border-color: #7D3C98; box-shadow: 0 0 0 1px #7D3C98; }
        .tv-interval { padding: 0.25rem 0.75rem; border: 1px solid #D1D5DB; border-radius: 0.375rem; color: #374151; }
        .tv-interval[aria-pressed="true"] { background: #7D3C98; border-color: #7D3C98; color: #fff; }

        .tv-root {
            --u: min(1vw, 1.78vh);
            --bg: #0F0A14;
            --panel: #1A1220;
            --line: #2C2236;
            --text: #EDE7F2;
            --muted: #A59BB0;
            --brand: #7D3C98;
            --accent: #EAB308;
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            color: var(--text);
            background-color: var(--bg);
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: calc(var(--u) * 3) calc(var(--u) * 3);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .tv-root:not(.tv-awake) { cursor: none; }
        .tv-header {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: calc(var(--u) * 2);
            padding: calc(var(--u) * 0.7) calc(var(--u) * 1.5);
            background: #160F1C;
            border-bottom: 1px solid var(--line);
        }
        .tv-brand { display: flex; align-items: center; gap: calc(var(--u) * 0.8); }
        .tv-brand img { width: calc(var(--u) * 2.8); height: calc(var(--u) * 2.8); border-radius: 50%; background: #fff; }
        .tv-brand-name { font-size: calc(var(--u) * 1.35); font-weight: 700; }
        .tv-brand-page, .tv-date, .tv-pager-label { font-size: max(13px, calc(var(--u) * 0.85)); color: var(--muted); }
        .tv-clock { text-align: right; }
        .tv-time { font-size: calc(var(--u) * 2); font-weight: 700; line-height: 1.1; font-variant-numeric: tabular-nums; }

        .tv-pager { display: flex; flex-direction: column; align-items: center; gap: calc(var(--u) * 0.4); }
        .tv-root[data-mode="cinema"] .tv-pager, .tv-root.is-single .tv-pager, .tv-root.is-single .tv-paging { visibility: hidden; }
        .tv-pager-bars { display: flex; gap: calc(var(--u) * 0.4); }
        .tv-pager-bar { width: calc(var(--u) * 4.5); height: calc(var(--u) * 0.3); border-radius: 999px; background: var(--line); overflow: hidden; }
        .tv-pager-bar span { display: block; width: 0; height: 100%; background: var(--accent); }
        .tv-pager-bar.is-done span { width: 100%; background: var(--brand); }

        .tv-kpis {
            display: grid;
            grid-template-columns: repeat(var(--kpi-count, 8), minmax(0, 1fr));
            gap: calc(var(--u) * 0.6);
            padding: calc(var(--u) * 0.9) calc(var(--u) * 1.5) 0;
        }
        .tv-kpi, .tv-card, .tv-cinema-frame {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: calc(var(--u) * 0.4);
        }
        .tv-kpi { min-width: 0; padding: calc(var(--u) * 0.55) calc(var(--u) * 0.8); animation: tv-in 0.5s ease-out both; animation-delay: var(--d, 0s); }
        .tv-kpi-label { font-size: max(12px, calc(var(--u) * 0.8)); color: var(--muted); }
        .tv-kpi-value { font-size: calc(var(--u) * 1.9); font-weight: 700; line-height: 1.2; color: var(--accent); font-variant-numeric: tabular-nums; }
        .tv-kpi-meta, .tv-card-title { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .tv-kpi-meta { font-size: max(11px, calc(var(--u) * 0.7)); color: #7E7189; }

        .tv-stage { flex: 1; min-height: 0; display: flex; padding: calc(var(--u) * 0.9) calc(var(--u) * 1.5) calc(var(--u) * 1.2); }
        .tv-wall { flex: 1; min-height: 0; display: grid; gap: calc(var(--u) * 0.6); }
        .tv-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 0;
            padding: calc(var(--u) * 0.6) calc(var(--u) * 0.8) calc(var(--u) * 0.2);
            animation: tv-in 0.5s ease-out both;
            animation-delay: var(--d, 0s);
            transition: opacity 0.25s;
        }
        .tv-wall.is-leaving .tv-card { opacity: 0; }
        .tv-card-title { font-size: max(12px, calc(var(--u) * 0.85)); font-weight: 600; line-height: 1.3; }
        .tv-card-body { flex: 1; min-height: 0; }

        .tv-cinema { flex: 1; min-width: 0; min-height: 0; display: flex; flex-direction: column; gap: calc(var(--u) * 0.8); }
        .tv-root[data-mode="cinema"] .tv-kpis, .tv-root[data-mode="cinema"] .tv-wall { display: none; }
        .tv-root[data-mode="command"] .tv-cinema { display: none; }
        .tv-cinema-head { display: flex; align-items: flex-end; justify-content: space-between; gap: calc(var(--u) * 2); }
        .tv-cinema-title { font-size: calc(var(--u) * 2.4); font-weight: 700; line-height: 1.1; animation: tv-in 0.5s ease-out both; }
        .tv-cinema-sub { margin-top: calc(var(--u) * 0.3); font-size: calc(var(--u) * 1.05); color: var(--muted); animation: tv-in 0.5s 0.08s ease-out both; }
        .tv-cinema-count { font-size: calc(var(--u) * 1.1); color: var(--muted); white-space: nowrap; font-variant-numeric: tabular-nums; }
        .tv-cinema-frame { position: relative; flex: 1; min-height: 0; overflow: hidden; }
        .tv-slide { position: absolute; inset: 0; padding: calc(var(--u) * 1) calc(var(--u) * 1.2); transition: opacity 0.6s ease, transform 0.6s ease; }
        .tv-slide.is-hidden { opacity: 0; transform: translateY(calc(var(--u) * 0.8)); }
        .tv-progress { height: calc(var(--u) * 0.3); border-radius: 999px; background: var(--line); overflow: hidden; }
        .tv-progress span { display: block; width: 0; height: 100%; background: var(--accent); }
        .tv-progress span.is-running, .tv-pager-bar span.is-running { animation: tv-progress var(--dur, 12s) linear forwards; }
        .tv-root.is-paused .tv-progress span, .tv-root.is-paused .tv-pager-bar span { animation-play-state: paused; }

        .tv-controls {
            position: absolute;
            right: calc(var(--u) * 1.5);
            bottom: calc(var(--u) * 1.8);
            display: flex;
            gap: 0.5rem;
            padding: 0.5rem;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 0.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }
        .tv-root.tv-awake .tv-controls { opacity: 1; pointer-events: auto; }
        .tv-controls button { padding: 0.5rem 0.9rem; border: 1px solid #3A2E45; border-radius: 0.375rem; font-size: max(14px, calc(var(--u) * 0.8)); font-weight: 600; color: var(--text); }
        .tv-controls button:hover { background: var(--line); }
        .tv-controls .tv-exit, .tv-controls .tv-exit:hover { color: #fff; background: var(--brand); border-color: var(--brand); }

        @keyframes tv-in { from { opacity: 0; transform: translateY(calc(var(--u) * 0.6)); } to { opacity: 1; transform: none; } }
        @keyframes tv-progress { from { width: 0; } to { width: 100%; } }
    </style>

    <script src="{{ $charts['roleDistribution']->cdn() }}"></script>
    @foreach ($slideshowCharts as $chart)
        {!! $chart->script() !!}
    @endforeach
    @foreach ($charts as $chart)
        {!! $chart->script() !!}
    @endforeach
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const root = document.querySelector('[data-chart-slideshow]');

            if (!root) {
                return;
            }

            // ---- Windowed slideshow ----------------------------------------------------------
            const slides = Array.from(root.querySelectorAll('[data-chart-slide]'));
            const choices = Array.from(root.querySelectorAll('[data-chart-choice]'));
            const dots = Array.from(root.querySelectorAll('[data-chart-dot]'));
            const menu = root.querySelector('[data-chart-menu]');
            const menuToggle = root.querySelector('[data-chart-menu-toggle]');
            const title = root.querySelector('[data-chart-current-title]');
            const counter = root.querySelector('[data-chart-counter]');
            const storageKey = 'databaseAnalyticsSlideshowCharts';
            const allKeys = slides.map((slide) => slide.dataset.chartSlide);
            let activeKey = allKeys[0] || null;
            let timer = null;

            function enabledKeys() {
                const selected = choices
                    .filter((choice) => choice.checked)
                    .map((choice) => choice.value)
                    .filter((key) => allKeys.includes(key));

                return selected.length ? selected : allKeys;
            }

            function visibleSlides() {
                const selected = enabledKeys();

                return slides.filter((slide) => selected.includes(slide.dataset.chartSlide));
            }

            function setActive(key) {
                const selectedSlides = visibleSlides();

                if (!selectedSlides.length) {
                    return;
                }

                const activeSlide = selectedSlides.find((slide) => slide.dataset.chartSlide === key) || selectedSlides[0];
                activeKey = activeSlide.dataset.chartSlide;
                const enabled = enabledKeys();

                slides.forEach((slide) => {
                    const isActive = slide.dataset.chartSlide === activeKey;
                    slide.classList.toggle('opacity-100', isActive);
                    slide.classList.toggle('opacity-0', !isActive);
                    slide.classList.toggle('pointer-events-none', !isActive);
                    slide.classList.toggle('hidden', !isActive);
                    slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
                });

                dots.forEach((dot) => {
                    const isActive = dot.dataset.chartDot === activeKey;
                    dot.classList.toggle('hidden', !enabled.includes(dot.dataset.chartDot));
                    dot.classList.toggle('bg-gray-900', isActive);
                    dot.classList.toggle('bg-gray-300', !isActive);
                });

                title.textContent = activeSlide.dataset.chartLabel;
                counter.textContent = `${selectedSlides.indexOf(activeSlide) + 1} of ${selectedSlides.length}`;
                window.dispatchEvent(new Event('resize'));
            }

            function move(direction) {
                const selectedSlides = visibleSlides();

                if (!selectedSlides.length) {
                    return;
                }

                const currentIndex = selectedSlides.findIndex((slide) => slide.dataset.chartSlide === activeKey);
                const nextIndex = (currentIndex + direction + selectedSlides.length) % selectedSlides.length;
                setActive(selectedSlides[nextIndex].dataset.chartSlide);
            }

            function restartTimer() {
                window.clearInterval(timer);

                if (tv.open) {
                    return;
                }

                timer = window.setInterval(() => move(1), 8000);
            }

            try {
                const saved = (JSON.parse(localStorage.getItem(storageKey)) || []).filter((key) => allKeys.includes(key));

                if (saved.length) {
                    choices.forEach((choice) => {
                        choice.checked = saved.includes(choice.value);
                    });
                }
            } catch (error) {
                // Ignore unreadable saved selection.
            }

            choices.forEach((choice) => {
                choice.addEventListener('change', () => {
                    if (!choices.some((item) => item.checked)) {
                        choice.checked = true;
                    }

                    try {
                        localStorage.setItem(storageKey, JSON.stringify(enabledKeys()));
                    } catch (error) {
                        // Storage may be unavailable; the selection still applies for this visit.
                    }

                    setActive(activeKey);
                    restartTimer();
                });
            });

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    setActive(dot.dataset.chartDot);
                    restartTimer();
                });
            });

            root.querySelector('[data-chart-prev]').addEventListener('click', () => {
                move(-1);
                restartTimer();
            });

            root.querySelector('[data-chart-next]').addEventListener('click', () => {
                move(1);
                restartTimer();
            });

            menuToggle.addEventListener('click', (event) => {
                event.stopPropagation();
                menu.classList.toggle('hidden');
            });

            document.addEventListener('click', (event) => {
                if (!root.contains(event.target)) {
                    menu.classList.add('hidden');
                }
            });

            // ---- Full screen display ---------------------------------------------------------
            // Chart definitions and styling come from Larapex (AdminAnalyticController::tvChartPayload);
            // this only sizes them to the screen.
            const TV_CHARTS = @json($tvCharts);
            const TV_STATS = @json($stats);
            const INTERVAL_KEY = 'databaseAnalyticsTvInterval';

            const picker = document.querySelector('[data-tv-picker]');
            const el = document.querySelector('[data-tv]');
            const ui = {
                time: el.querySelector('[data-tv-time]'),
                date: el.querySelector('[data-tv-date]'),
                kpis: el.querySelector('[data-tv-kpis]'),
                wall: el.querySelector('[data-tv-wall]'),
                frame: el.querySelector('[data-tv-frame]'),
                title: el.querySelector('[data-tv-title]'),
                sub: el.querySelector('[data-tv-sub]'),
                count: el.querySelector('[data-tv-count]'),
                progress: el.querySelector('[data-tv-progress]'),
                pageLabel: el.querySelector('[data-tv-page-label]'),
                pagerBars: el.querySelector('[data-tv-pager-bars]'),
                pauseButton: el.querySelector('[data-tv-action="pause"]'),
            };
            const tv = {
                open: false,
                mode: 'command',
                native: false,
                charts: [],
                slide: null,
                index: 0,
                page: 0,
                paused: false,
                interval: 12,
                size: '',
                slideTimer: null,
                clockTimer: null,
                idleTimer: null,
                resizeTimer: null,
            };

            try {
                tv.interval = parseInt(localStorage.getItem(INTERVAL_KEY), 10) || 12;
            } catch (error) {
                tv.interval = 12;
            }

            const synced = el.querySelector('[data-tv-synced]');
            const syncedAt = new Date(synced.dataset.time);
            synced.textContent = `Database analytics · data as of ${syncedAt.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' })}`;

            function make(tag, className, text) {
                const node = document.createElement(tag);
                node.className = className;

                if (text !== undefined) {
                    node.textContent = text;
                }

                return node;
            }

            function tvDefs() {
                return TV_CHARTS;
            }

            function shortLabel(value) {
                const text = String(value);
                const week = text.match(/^Week (\d+)$/);

                if (week) {
                    return 'W' + week[1];
                }

                return /^(Monday|Tuesday|Wednesday|Thursday|Friday)$/.test(text) ? text.slice(0, 3) : text;
            }

            function chartOptions(def, height, large, width) {
                const options = JSON.parse(JSON.stringify(def.options));
                const fontSize = Math.round(Math.max(large ? 16 : 11, window.innerWidth * (large ? 0.009 : 0.0058))) + 'px';
                const style = { fontSize };

                const isDonut = options.chart.type === 'donut';
                options.chart = {
                    ...options.chart,
                    height: Math.max(60, Math.floor(height)),
                    background: 'transparent',
                    parentHeightOffset: 0,
                    redrawOnParentResize: false,
                    animations: { enabled: true, speed: 900, animateGradually: { enabled: true, delay: 80 } },
                };

                if (isDonut || options.chart.type === 'heatmap') {
                    options.stroke = { width: 2, colors: ['#1A1220'] };
                }
                options.xaxis.labels = { ...options.xaxis.labels, style, hideOverlappingLabels: true, trim: true };
                options.yaxis = {
                    ...options.yaxis,
                    labels: { ...options.yaxis.labels, style, maxWidth: def.horizontal ? Math.round(window.innerWidth * (large ? 0.18 : 0.07)) : 160 },
                };
                options.legend = { ...options.legend, fontSize };
                options.dataLabels = { ...options.dataLabels, style };
                options.tooltip = { style };

                if (!large) {
                    options.xaxis.labels.rotate = 0;
                    options.xaxis.categories = options.xaxis.categories.map(shortLabel);
                    // Left padding 0 lines the plot up with the tile title.
                    options.grid = { ...options.grid, padding: { top: -8, right: 4, bottom: 0, left: 0 } };
                    // A short tile can't fit a legend without squashing the plot.
                    options.legend.show = height >= 130 && (isDonut ? width >= 320 : options.series.length > 1);

                    if (isDonut && !options.legend.show) {
                        options.dataLabels = { ...options.dataLabels, enabled: true };
                    }
                    options.legend.position = isDonut ? 'right' : 'top';
                    options.legend.horizontalAlign = 'left';
                    options.legend.itemMargin = { horizontal: 6, vertical: 0 };

                    // Rankings are sorted server-side; a small tile only has room for the leaders.
                    if (def.horizontal && options.xaxis.categories.length > 6) {
                        options.xaxis.categories = options.xaxis.categories.slice(0, 6);
                        options.series = options.series.map((series) => ({ ...series, data: series.data.slice(0, 6) }));
                    }
                }

                return options;
            }

            function renderChart(mount, def, height, large) {
                const chart = new ApexCharts(mount, chartOptions(def, height, large, mount.clientWidth));
                chart.render();

                return chart;
            }

            function destroyCharts() {
                tv.charts.forEach((chart) => chart.destroy());
                tv.charts = [];
                window.clearTimeout(tv.slideTimer);

                if (tv.slide) {
                    tv.slide.chart.destroy();
                    tv.slide = null;
                }

                ui.wall.replaceChildren();
                ui.frame.replaceChildren();
            }

            function tickClock() {
                const now = new Date();
                ui.time.textContent = now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                ui.date.textContent = now.toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            }

            function countUp(node, target) {
                const start = performance.now();
                const duration = 1400;

                function frame(now) {
                    const progress = Math.min(1, (now - start) / duration);
                    node.textContent = Math.round(target * (1 - Math.pow(1 - progress, 3))).toLocaleString();

                    if (progress < 1 && tv.open) {
                        requestAnimationFrame(frame);
                    }
                }

                requestAnimationFrame(frame);
                // Lands on the real number even if the browser throttles animation frames.
                window.setTimeout(() => {
                    node.textContent = target.toLocaleString();
                }, duration + 100);
            }

            // -- All charts (paged)
            function buildKpis() {
                ui.kpis.replaceChildren();
                ui.kpis.style.setProperty('--kpi-count', TV_STATS.length);

                TV_STATS.forEach((stat, index) => {
                    const tile = make('div', 'tv-kpi');
                    const value = make('div', 'tv-kpi-value', '0');
                    tile.style.setProperty('--d', `${index * 0.06}s`);
                    tile.append(make('div', 'tv-kpi-label', stat.label), value, make('div', 'tv-kpi-meta', stat.meta || ' '));
                    ui.kpis.append(tile);
                    countUp(value, Number(stat.value) || 0);
                });
            }

            function pageSize(count) {
                return count > 12 ? Math.ceil(count / 2) : count;
            }

            function bestGrid(count, width, height, gap) {
                let best = null;

                for (let cols = 1; cols <= count; cols++) {
                    const rows = Math.ceil(count / cols);
                    const cellWidth = (width - gap * (cols - 1)) / cols;
                    const cellHeight = (height - gap * (rows - 1)) / rows;
                    const score = Math.abs(Math.log((cellWidth / cellHeight) / 1.6)) + ((cols * rows - count) / count) * 2.5;

                    if (!best || score < best.score) {
                        best = { cols, rows, score };
                    }
                }

                return best;
            }

            function renderPager(pages) {
                el.classList.toggle('is-single', tv.mode === 'command' && pages < 2);
                ui.pageLabel.textContent = `Page ${tv.page + 1} of ${pages}`;
                ui.pagerBars.replaceChildren();

                for (let page = 0; page < pages; page++) {
                    const bar = make('span', page < tv.page ? 'tv-pager-bar is-done' : 'tv-pager-bar');
                    bar.append(make('span', ''));
                    ui.pagerBars.append(bar);
                }
            }

            function renderCommand() {
                const all = tvDefs();
                const size = Math.max(1, pageSize(all.length));
                const pages = Math.max(1, Math.ceil(all.length / size));
                tv.page = (tv.page + pages) % pages;
                const defs = all.slice(tv.page * size, tv.page * size + size);

                // Lay out for a full page so tiles keep the same size on every page.
                const rect = ui.wall.getBoundingClientRect();
                const gap = parseFloat(getComputedStyle(ui.wall).rowGap) || 8;
                const grid = bestGrid(size, rect.width, rect.height, gap);
                ui.wall.style.gridTemplateColumns = `repeat(${grid.cols}, minmax(0, 1fr))`;
                ui.wall.style.gridTemplateRows = `repeat(${grid.rows}, minmax(0, 1fr))`;
                renderPager(pages);

                const bodies = defs.map((def, index) => {
                    const card = make('article', 'tv-card');
                    const body = make('div', 'tv-card-body');
                    card.style.setProperty('--d', `${index * 0.05}s`);
                    card.append(make('h3', 'tv-card-title', def.label), body);
                    ui.wall.append(card);

                    return body;
                });

                bodies.forEach((body, index) => {
                    window.setTimeout(() => {
                        if (tv.open && tv.mode === 'command' && body.isConnected) {
                            tv.charts.push(renderChart(body, defs[index], body.clientHeight, false));
                        }
                    }, 150 + index * 50);
                });

                scheduleNext();
            }

            function showPage(page) {
                window.clearTimeout(tv.slideTimer);
                ui.wall.classList.add('is-leaving');

                window.setTimeout(() => {
                    if (!tv.open || tv.mode !== 'command') {
                        return;
                    }

                    tv.charts.forEach((chart) => chart.destroy());
                    tv.charts = [];
                    ui.wall.replaceChildren();
                    ui.wall.classList.remove('is-leaving');
                    tv.page = page;
                    renderCommand();
                }, 280);
            }

            // -- Timing shared by both modes
            function progressBar() {
                if (tv.mode === 'cinema') {
                    return ui.progress;
                }

                const bar = ui.pagerBars.children[tv.page];

                return bar ? bar.firstElementChild : null;
            }

            function scheduleNext() {
                window.clearTimeout(tv.slideTimer);

                if (tv.paused || el.classList.contains('is-single')) {
                    return;
                }

                const bar = progressBar();

                if (bar) {
                    bar.classList.remove('is-running');
                    void bar.offsetWidth;
                    bar.style.setProperty('--dur', `${tv.interval}s`);
                    bar.classList.add('is-running');
                }

                tv.slideTimer = window.setTimeout(() => step(1), tv.interval * 1000);
            }

            function step(direction) {
                if (tv.mode === 'command') {
                    showPage(tv.page + direction);
                } else {
                    showSlide(tv.index + direction);
                }
            }

            // -- Slideshow
            function showSlide(index) {
                const defs = tvDefs();

                if (!defs.length) {
                    return;
                }

                tv.index = (index + defs.length) % defs.length;
                const def = defs[tv.index];
                ui.title.textContent = def.label;
                ui.sub.textContent = def.subtitle || '';
                ui.count.textContent = `${tv.index + 1} / ${defs.length}`;
                [ui.title, ui.sub].forEach((node) => {
                    node.style.animation = 'none';
                    void node.offsetWidth;
                    node.style.animation = '';
                });

                const previous = tv.slide;
                const slide = make('div', 'tv-slide is-hidden');
                const mount = make('div', '');
                slide.append(mount);
                ui.frame.append(slide);

                const style = getComputedStyle(slide);
                const height = slide.clientHeight - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom);
                tv.slide = { node: slide, chart: renderChart(mount, def, height, true) };
                window.setTimeout(() => slide.classList.remove('is-hidden'), 20);

                if (previous) {
                    previous.node.classList.add('is-hidden');
                    window.setTimeout(() => {
                        previous.chart.destroy();
                        previous.node.remove();
                    }, 650);
                }

                scheduleNext();
            }

            function setPaused(paused) {
                tv.paused = paused;
                el.classList.toggle('is-paused', paused);
                ui.pauseButton.textContent = paused ? 'Play' : 'Pause';

                if (paused) {
                    window.clearTimeout(tv.slideTimer);
                } else {
                    scheduleNext();
                }
            }

            // -- Open, close, input
            function render() {
                tv.size = `${window.innerWidth}x${window.innerHeight}`;
                destroyCharts();
                el.dataset.mode = tv.mode;
                el.classList.remove('is-single');

                if (tv.mode === 'command') {
                    buildKpis();
                    renderCommand();
                } else {
                    showSlide(tv.index);
                }
            }

            function switchMode() {
                tv.mode = tv.mode === 'command' ? 'cinema' : 'command';
                render();
            }

            function wake() {
                el.classList.add('tv-awake');
                window.clearTimeout(tv.idleTimer);
                tv.idleTimer = window.setTimeout(() => el.classList.remove('tv-awake'), 2500);
            }

            async function openTv(mode) {
                picker.hidden = true;
                Object.assign(tv, { open: true, mode, index: 0, page: 0, paused: false });
                el.classList.remove('is-paused');
                ui.pauseButton.textContent = 'Pause';
                window.clearInterval(timer);
                el.hidden = false;
                document.documentElement.style.overflow = 'hidden';
                tickClock();
                tv.clockTimer = window.setInterval(tickClock, 1000);

                if (el.requestFullscreen) {
                    try {
                        await el.requestFullscreen();
                        tv.native = true;
                    } catch (error) {
                        tv.native = false;
                    }
                }

                // Measure after the browser has finished entering full screen.
                window.setTimeout(render, 150);
                wake();
            }

            function closeTv() {
                if (!tv.open) {
                    return;
                }

                tv.open = false;
                destroyCharts();
                window.clearInterval(tv.clockTimer);
                window.clearTimeout(tv.idleTimer);
                el.hidden = true;
                document.documentElement.style.overflow = '';

                if (document.fullscreenElement === el) {
                    document.exitFullscreen().catch(() => {});
                }

                tv.native = false;
                setActive(activeKey);
                restartTimer();
            }

            function markInterval() {
                picker.querySelectorAll('[data-tv-interval]').forEach((button) => {
                    button.setAttribute('aria-pressed', Number(button.dataset.tvInterval) === tv.interval ? 'true' : 'false');
                });
            }

            root.querySelector('[data-chart-fullscreen]').addEventListener('click', () => {
                markInterval();
                picker.hidden = false;
                picker.querySelector('[data-tv-launch]').focus();
            });
            picker.querySelector('[data-tv-picker-close]').addEventListener('click', () => {
                picker.hidden = true;
            });
            picker.addEventListener('click', (event) => {
                if (event.target === picker) {
                    picker.hidden = true;
                }
            });
            picker.querySelectorAll('[data-tv-launch]').forEach((button) => {
                button.addEventListener('click', () => openTv(button.dataset.tvLaunch));
            });
            picker.querySelectorAll('[data-tv-interval]').forEach((button) => {
                button.addEventListener('click', () => {
                    tv.interval = Number(button.dataset.tvInterval);
                    markInterval();

                    try {
                        localStorage.setItem(INTERVAL_KEY, String(tv.interval));
                    } catch (error) {
                        // Storage may be unavailable; the speed still applies for this visit.
                    }
                });
            });

            el.querySelectorAll('[data-tv-action]').forEach((button) => {
                button.addEventListener('click', () => {
                    const action = button.dataset.tvAction;

                    if (action === 'exit') {
                        closeTv();
                    } else if (action === 'switch') {
                        switchMode();
                    } else if (action === 'prev') {
                        step(-1);
                    } else if (action === 'next') {
                        step(1);
                    } else if (action === 'pause') {
                        setPaused(!tv.paused);
                    }
                });
            });

            el.addEventListener('mousemove', wake);

            document.addEventListener('fullscreenchange', () => {
                if (tv.open && tv.native && document.fullscreenElement !== el) {
                    closeTv();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (!picker.hidden && event.key === 'Escape') {
                    picker.hidden = true;
                    return;
                }

                if (!tv.open) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeTv();
                } else if (event.key === 'm' || event.key === 'M') {
                    switchMode();
                } else if (el.classList.contains('is-single')) {
                    return;
                } else if (event.key === 'ArrowRight') {
                    step(1);
                } else if (event.key === 'ArrowLeft') {
                    step(-1);
                } else if (event.key === ' ') {
                    event.preventDefault();
                    setPaused(!tv.paused);
                }
            });

            window.addEventListener('resize', () => {
                if (!tv.open) {
                    return;
                }

                window.clearTimeout(tv.resizeTimer);
                tv.resizeTimer = window.setTimeout(() => {
                    if (tv.open && tv.size !== `${window.innerWidth}x${window.innerHeight}`) {
                        render();
                    }
                }, 300);
            });

            setActive(activeKey);
            restartTimer();
        });
    </script>
</x-layout>
