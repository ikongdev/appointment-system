<x-app-layout>
    <div class="py-8 max-w-5xl mx-auto px-4">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="mb-4 text-4xl font-bold text-[#5a0a0a]">MY APPOINTMENTS</h1>
            <a href="{{ route('customer.book.create') }}" class="px-4 py-2 bg-[#5a0a0a] text-white rounded-md">
                + BOOK APPOINTMENT
            </a>
        </div>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif

        @if ($errors->has('cancel'))
            <div class="mt-4 p-3 bg-red-100 rounded">{{ $errors->first('cancel') }}</div>
        @endif

        <div class="mt-6 bg-white/40 backdrop-blur shadow rounded overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b">
                        <tr class="text-left">
                            <th class="p-3">Service</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Time</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appt)
                            <tr class="border-b">
                                <td class="p-3">
                                    <div class="font-medium">{{ $appt->service->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $appt->service->category }}</div>
                                </td>
                                <td class="p-3">{{ $appt->start_at->format('M d, Y') }}</td>
                                <td class="p-3">
                                    {{ $appt->start_at->format('h:i A') }} - {{ $appt->end_at->format('h:i A') }}
                                </td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded border">
                                        {{ ucfirst($appt->status) }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    @if ($appt->status === 'pending')
                                        <form method="POST" action="{{ route('customer.appointments.cancel', $appt) }}"
                                              onsubmit="return confirm('Cancel this appointment?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-2 bg-[#5a0a0a] text-white rounded">Cancel</button>
                                        </form>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="5">No appointments yet.</td></tr>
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
