<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-[#5a0a0a]">APPOINTMENT MANAGEMENT</h1>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif

        @if ($errors->has('action'))
            <div class="mt-4 p-3 bg-red-100 rounded">{{ $errors->first('action') }}</div>
        @endif

        <div class="mt-6 bg-white/40 backdrop-blur shadow rounded overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b">
                        <tr class="text-left">
                            <th class="p-3 text-center">Date/Time</th>
                            <th class="p-3 text-center">Customer</th>
                            <th class="p-3 text-center">Service</th>
                            <th class="p-3 text-center">Notes</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appt)
                            <tr class="border-b align-top">
                                <td class="p-3 text-center">
                                    <div>{{ $appt->start_at->format('M d, Y') }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $appt->start_at->format('h:i A') }} - {{ $appt->end_at->format('h:i A') }}
                                    </div>
                                </td>

                                <td class="p-3 text-center">
                                    <div class="font-medium">{{ $appt->customer->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $appt->customer->email }}</div>
                                </td>

                                <td class="p-3 text-center">
                                    <div class="font-medium">{{ $appt->service->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $appt->service->category }}</div>
                                </td>

                                <td class="p-3 text-center">
                                    {{ $appt->notes ?? '-' }}
                                </td>

                                <td class="p-3 text-center">
                                    <span class="px-2 py-1 rounded border">{{ ucfirst($appt->status) }}</span>
                                </td>

                                <td class="p-3 space-y-2">
                                    @if ($appt->status === 'approved')
                                        <form method="POST" action="{{ route('stylist.appointments.complete', $appt) }}">
                                            @csrf
                                            <button class="px-3 py-2 bg-[#5a0a0a] text-white rounded w-full" type="submit">
                                                Mark Complete
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('stylist.appointments.cancel', $appt) }}"
                                              onsubmit="return confirm('Cancel this appointment?')">
                                            @csrf
                                            <button class="px-3 py-2 border rounded w-full text-red-600" type="submit">
                                                Cancel
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="6">No appointments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $appointments->links() }}
        </div>
    </div>
</x-app-layout>
