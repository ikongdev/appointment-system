<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4  text-[#5a0a0a]">
        <h1 class="text-4xl font-bold text-[#5a0a0a]">DASHBOARD</h1>
        
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-4 min-h-[135px] bg-[#E49DAF] shadow rounded">
                <div class="text-sm ">Pending Bookings</div>
                <div class="text-4xl sm:text-6xl font-bold">{{ $pendingCount }}</div>
            </div>
            <div class="p-4 min-h-[135px] bg-[#E49DAF] shadow rounded">
                <div class="text-sm">Today Approved</div>
                <div class="text-4xl sm:text-6xl font-bold">{{ $todayApprovedCount }}</div>
            </div>
            <div class="p-4 min-h-[135px] bg-[#E49DAF] shadow rounded">
                <div class="text-sm">Today Completed</div>
                <div class="text-4xl sm:text-6xl font-bold">{{ $todayCompletedCount }}</div>
            </div>
            <div class="p-4 min-h-[135px] bg-[#E49DAF] shadow rounded">
                <div class="text-sm">Today Cancelled</div>
                <div class="text-4xl sm:text-6xl font-bold">{{ $todayCancelledCount }}</div>
            </div>
        </div>

        <div class="mt-8 bg-white/40 backdrop-blur shadow rounded overflow-hidden">
            <div class="p-4 font-semibold border-b">Today's Appointments</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b">
                        <tr class="text-left">
                            <th class="p-3 text-center">Time</th>
                            <th class="p-3 text-center">Customer</th>
                            <th class="p-3 text-center">Service</th>
                            <th class="p-3 text-center">Stylist</th>
                            <th class="p-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($todayAppointments as $appt)
                            <tr class="border-b">
                                <td class="p-3 text-center">
                                    {{ $appt->start_at->format('h:i A') }} - {{ $appt->end_at->format('h:i A') }}
                                </td>
                                <td class="p-3 text-center">{{ $appt->customer->name }}</td>
                                <td class="p-3 text-center">{{ $appt->service->name }}</td>
                                <td class="p-3 text-center">{{ $appt->stylist?->name ?? '-' }}</td>
                                <td class="p-3 text-center">{{ ucfirst($appt->status) }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-8 text-center" colspan="5">No appointments today.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
