<x-app-layout>
    <div class="py-8 max-w-3xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-[#5a0a0a]">AVAILABILITY MANAGEMENT</h1>
        <div class="mt-6 px-4 sm:px-10 pb-[20px] bg-white/40 backdrop-blur shadow rounded-xl overflow-hidden">
            @if (session('success'))
                <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('stylist.availability.update') }}" class="mt-6 space-y-4">
                @csrf

                @php
                    $days = [
                        0 => 'Sunday',
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                    ];
                @endphp

                @foreach ($days as $day => $label)
                    @php
                        $row = $availabilities[$day] ?? null;
                    @endphp

                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <label class="flex items-center gap-2 w-full sm:w-40">
                            <input class="rounded-full" type="checkbox" name="days[{{ $day }}][enabled]"
                                {{ $row?->is_available ? 'checked' : '' }}>
                            {{ $label }}
                        </label>

                        <input class="w-full sm:w-auto" type="time" name="days[{{ $day }}][start]"
                            value="{{ $row?->start_time ?? '09:00' }}"
                            class="border rounded px-2 py-1">

                        <span class="hidden sm:inline">to</span>

                        <input class="w-full sm:w-auto" type="time" name="days[{{ $day }}][end]"
                            value="{{ $row?->end_time ?? '18:00' }}"
                            class="border rounded px-2 py-1">
                    </div>
                @endforeach

                <div class="pt-4 flex justify-end">
                    <button class="px-4 py-2 bg-[#5a0a0a] text-white rounded">
                    SAVE CHANGES
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
