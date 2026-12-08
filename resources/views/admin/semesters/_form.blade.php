@php
    // $prefill is either an existing Semester (edit) or a throwaway one
    // carrying sensible defaults (create), so this partial can serve both.
    $prefill ??= new \App\Models\Semester();
    $currentYear = now()->year;
    $tlLimits = $prefill->teamLeaderSlotLimits();
    $capacityGrid = $prefill->tableCapacityGrid();
    $input = 'w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 shadow-sm transition focus:border-[#7D3C98] focus:outline-none focus:ring-2 focus:ring-[#7D3C98]/30';
@endphp

<div class="space-y-8">
    <section>
        <h3 class="text-base font-semibold text-gray-900">Term and dates</h3>
        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="year" class="mb-1 block text-sm font-medium text-gray-700">Year</label>
                <select name="year" id="year" class="{{ $input }}">
                    @for ($y = $currentYear - 1; $y <= $currentYear + 3; $y++)
                        <option value="{{ $y }}" {{ (int) old('year', $prefill->year ?? $currentYear) === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label for="term" class="mb-1 block text-sm font-medium text-gray-700">Semester</label>
                <select name="term" id="term" class="{{ $input }}">
                    @foreach (\App\Models\Semester::TERMS as $value => $label)
                        <option value="{{ $value }}" {{ (int) old('term', $prefill->term ?? 1) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="start_date" class="mb-1 block text-sm font-medium text-gray-700">Start date</label>
                <input type="date" name="start_date" id="start_date"
                    value="{{ old('start_date', optional($prefill->start_date)->format('Y-m-d')) }}"
                    class="{{ $input }}">
            </div>
            <div>
                <label for="end_date" class="mb-1 block text-sm font-medium text-gray-700">End date</label>
                <input type="date" name="end_date" id="end_date"
                    value="{{ old('end_date', optional($prefill->end_date)->format('Y-m-d')) }}"
                    class="{{ $input }}">
            </div>
        </div>
    </section>

    <section class="border-t border-gray-100 pt-8">
        <h3 class="text-base font-semibold text-gray-900">Team leader slot limits</h3>
        <p class="mt-1 text-sm text-gray-500">The most team leaders that can reserve each time slot.</p>
        <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach (\App\Models\Semester::TEAM_LEADER_TIME_SLOTS as $slot)
                <div>
                    <label for="tl_limit_{{ $loop->index }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $slot }}</label>
                    <input type="number" min="0" id="tl_limit_{{ $loop->index }}" name="tl_limit[{{ $slot }}]"
                        value="{{ old('tl_limit.' . $slot, $tlLimits[$slot] ?? 0) }}"
                        class="{{ $input }}">
                </div>
            @endforeach
        </div>
    </section>

    <section class="border-t border-gray-100 pt-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Mentor and student table capacity</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Tables available for appointments in each day and hour. This is the same grid mentors and students book against.
                </p>
            </div>
            <div class="w-full sm:w-48">
                <label for="table_capacity_default" class="mb-1 block text-sm font-medium text-gray-700">Fallback table count</label>
                <input type="number" min="1" name="table_capacity_default" id="table_capacity_default"
                    value="{{ old('table_capacity_default', $prefill->tableCapacityDefault()) }}"
                    class="{{ $input }}">
            </div>
        </div>
        <p class="mt-2 text-xs text-gray-500">The fallback only applies to a time slot outside this grid.</p>

        <div class="mt-4 overflow-x-auto rounded-xl border border-gray-200">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left font-semibold">Day</th>
                        @foreach (\App\Models\Semester::HOUR_SLOTS as $slot)
                            <th scope="col" class="whitespace-nowrap px-2 py-3 text-center font-semibold">{{ $slot }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach (\App\Models\Semester::DAYS as $day)
                        <tr class="hover:bg-gray-50">
                            <th scope="row" class="px-4 py-2 text-left font-medium text-gray-900">{{ $day }}</th>
                            @foreach (\App\Models\Semester::HOUR_SLOTS as $slot)
                                <td class="px-2 py-2">
                                    <input type="number" min="0" name="capacity[{{ $day }}][{{ $slot }}]"
                                        aria-label="{{ $day }} {{ $slot }}"
                                        value="{{ old('capacity.' . $day . '.' . $slot, $capacityGrid[$day][$slot] ?? $prefill->tableCapacityDefault()) }}"
                                        class="{{ $input }} min-w-[4rem] text-center">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
