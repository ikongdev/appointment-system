<x-app-layout>
    <div class="py-8 max-w-5xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-[#5a0a0a]">DASHBOARD</h1>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="min-h-[140px] p-4 bg-[#E49DAF] shadow rounded">
                <div class="text-md text-[#5a0a0a]">Pending Bookings</div>
                <div class="text-4xl sm:text-6xl font-bold">{{ $pendingCount }}</div>
            </div>
            <div class="p-4 bg-[#E49DAF] shadow rounded">
                <div class="text-md text-[#5a0a0a]">Approved</div>
                <div class="text-4xl sm:text-6xl font-bold">{{ $approvedCount }}</div>
            </div>
            <div class="p-4 bg-[#E49DAF] shadow rounded">
                <div class="text-md text-[#5a0a0a]">Completed</div>
                <div class="text-4xl sm:text-6xl font-bold">{{ $completedCount }}</div>
            </div>
        </div>

        <div class="mt-8 p-4 bg-white/40 backdrop-blur shadow rounded-xl">
            <div class="font-semibold text-lg">Upcoming Appointment</div>

            @if($upcoming)
                <div class="mt-2">
                    <div class="font-medium mb-2">{{ $upcoming->service->name }}</div>
                    <div class="text-sm text-[#5a0a0a]">
                        {{ $upcoming->start_at->format('M d, Y h:i A') }} - {{ $upcoming->end_at->format('h:i A') }}
                    </div>
                    <div class="text-sm text-[#5a0a0a]">
                        Status: <span class="font-medium">{{ ucfirst($upcoming->status) }}</span>
                    </div>
                    <div class="text-sm text-[#5a0a0a]">
                        Stylist: {{ $upcoming->stylist?->name ?? 'To be assigned' }}
                    </div>
                </div>
            @else
                <div class="mt-2 text-[#5a0a0a]">No upcoming appointment.</div>
            @endif
        </div>
    </div>
</x-app-layout>
