<x-layout>
    @php
        $current = $semesters->firstWhere('is_current', true);
        // Reopen the "new semester" form when its own submission failed validation.
        $creating = $errors->any() && old('_semester_form') === 'create';
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Semesters</h1>
                <p class="mt-1 text-sm text-gray-500">Choose the current semester and set its scheduling limits.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center gap-2 self-start rounded-xl border border-[#7D3C98] px-4 py-2 text-sm font-medium text-[#7D3C98] transition-colors hover:bg-[#7D3C98] hover:text-white sm:self-auto">
                &larr; Dashboard
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($current)
            <section class="mb-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-2xl font-bold text-[#7D3C98]">{{ $current->name }}</h2>
                            <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Current</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $current->start_date->format('j M Y') }} – {{ $current->end_date->format('j M Y') }}
                            · {{ (int) ceil($current->start_date->diffInDays($current->end_date) / 7) }} weeks
                        </p>
                    </div>

                    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div class="rounded-xl bg-gray-50 px-4 py-3">
                            <dt class="text-xs text-gray-500">Team leader slots</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ array_sum($current->teamLeaderSlotLimits()) }}</dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 px-4 py-3">
                            <dt class="text-xs text-gray-500">Tables per week</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ collect($current->tableCapacityGrid())->flatten()->sum() }}</dd>
                        </div>
                        <div class="col-span-2 flex items-center sm:col-span-1">
                            <a href="{{ route('admin.semesters.edit', $current) }}"
                                class="w-full rounded-xl bg-[#7D3C98] px-4 py-3 text-center text-sm font-semibold text-white transition-colors hover:bg-[#6C3483]">
                                Edit limits
                            </a>
                        </div>
                    </dl>
                </div>
            </section>
        @endif

        <section class="mb-6 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900">All semesters</h2>
            </div>

            @if ($semesters->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Name</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Dates</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-6 py-3 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($semesters as $semester)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">{{ $semester->name }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                        {{ $semester->start_date->format('j M Y') }} – {{ $semester->end_date->format('j M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($semester->is_current)
                                            <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Current</span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600">Past</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.semesters.edit', $semester) }}"
                                                class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-semibold text-gray-700 transition-colors hover:border-[#7D3C98] hover:text-[#7D3C98]">
                                                Edit limits
                                            </a>
                                            @unless ($semester->is_current)
                                                <form method="POST" action="{{ route('admin.semesters.activate', $semester) }}"
                                                    onsubmit="return confirm({{ Js::from("Make {$semester->name} the current semester? Everyone will see this semester's data from now on.") }})">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit"
                                                        class="rounded-lg bg-[#7D3C98] px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-[#6C3483]">
                                                        Make current
                                                    </button>
                                                </form>
                                            @endunless
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="px-6 py-10 text-center text-sm text-gray-500">No semesters yet. Start one below.</p>
            @endif
        </section>

        <details class="group rounded-2xl border border-gray-100 bg-white shadow-sm" {{ $creating || $semesters->isEmpty() ? 'open' : '' }}>
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-4 [&::-webkit-details-marker]:hidden">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Start a new semester</h2>
                    <p class="mt-0.5 text-sm text-gray-500">Creates a new semester and makes it current. Nothing is deleted.</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-400 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </summary>

            <form method="POST" action="{{ route('admin.semesters.store') }}"
                class="border-t border-gray-100 px-6 py-6"
                onsubmit="return confirm('Start this semester and make it current? Everyone will move to the new semester.')">
                @csrf
                <input type="hidden" name="_semester_form" value="create">
                <p class="mb-6 rounded-lg bg-gray-50 px-4 py-3 text-sm text-gray-600">
                    Limits are prefilled from the current semester. Adjust anything that changes this term.
                </p>

                @include('admin.semesters._form', ['prefill' => $defaults])

                <div class="mt-8 flex justify-end border-t border-gray-100 pt-6">
                    <button type="submit"
                        class="rounded-xl bg-[#7D3C98] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#6C3483]">
                        Start new semester
                    </button>
                </div>
            </form>
        </details>
    </div>
</x-layout>
