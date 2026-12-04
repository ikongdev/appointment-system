<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-[#5a0a0a]">DASHBOARD</h1>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 min-h-[135px] bg-[#E49DAF] shadow rounded">
                <div class="text-md text-[#5a0a0a]">Upcoming Approved Appointments</div>
                <div class="text-4xl sm:text-6xl font-bold">{{ $upcomingCount }}</div>
            </div>

            <div class="p-4 min-h-[135px] bg-[#E49DAF] shadow rounded">
                <div class="text-sm text-[#5a0a0a]">Clients on Queue</div>
                @if($nextAppointment)
                    <div class="mt-1 text-2xl sm:text-4xl font-semibold">{{ $nextAppointment->customer->name }}</div>
                    <div class="text-sm text-[#5a0a0a]">
                        {{ $nextAppointment->start_at->format('M d, h:i A') }} - {{ $nextAppointment->service->name }}
                    </div>
                @else
                    <div class="mt-1 text-[#5a0a0a]">None</div>
                @endif
            </div>
        </div>

        <div class="mt-8 bg-white/40 backdrop-blur shadow rounded overflow-hidden">
            <div class="p-4 font-semibold border-b">Today's Schedule</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b">
                        <tr class="text-left">
                            <th class="p-3 text-center">Time</th>
                            <th class="p-3 text-center">Customer</th>
                            <th class="p-3 text-center">Service</th>
                            <th class="p-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($todaySchedule as $appt)
                            <tr class="border-b">
                                <td class="p-3 text-center">{{ $appt->start_at->format('h:i A') }} - {{ $appt->end_at->format('h:i A') }}</td>
                                <td class="p-3 text-center">{{ $appt->customer->name }}</td>
                                <td class="p-3 text-center">{{ $appt->service->name }}</td>
                                <td class="p-3 text-center">{{ ucfirst($appt->status) }}</td>
                            </tr>
                        @empty
                            <tr><td class="p-8 text-center" colspan="4">No schedule today.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
