<x-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Edit <span class="text-[#7D3C98]">{{ $semester->name }}</span>
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    @if ($semester->is_current)
                        This is the current semester. Changes apply right away.
                    @else
                        Past semester. Changes only affect its records.
                    @endif
                </p>
            </div>
            <a href="{{ route('admin.semesters.index') }}"
                class="inline-flex items-center gap-2 self-start rounded-xl border border-[#7D3C98] px-4 py-2 text-sm font-medium text-[#7D3C98] transition-colors hover:bg-[#7D3C98] hover:text-white sm:self-auto">
                &larr; Semesters
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.semesters.update', $semester) }}"
            class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            @include('admin.semesters._form', ['prefill' => $semester])

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                <a href="{{ route('admin.semesters.index') }}"
                    class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                    class="rounded-xl bg-[#7D3C98] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#6C3483]">
                    Save changes
                </button>
            </div>
        </form>
    </div>
</x-layout>
