<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4  text-[#5a0a0a]">
        <h1 class="text-4xl font-bold text-[#5a0a0a]">APPOINTMENT MANAGEMENT</h1>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif

        @if ($errors->has('approve'))
            <div class="mt-4 p-3 bg-red-100 rounded">{{ $errors->first('approve') }}</div>
        @endif

        <div class="mt-6 bg-white/40 backdrop-blur shadow rounded overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b">
                        <tr class="text-left">
                            <th class="p-3 text-center">DATE/TIME</th>
                            <th class="p-3 text-center">CUSTOMER</th>
                            <th class="p-3 text-center">SERVICE</th>
                            <th class="p-3 text-center">STATUS</th>
                            <th class="p-3 text-center">STYLIST</th>
                            <th class="p-3 text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appt)
                            <tr class="border-b align-top">
                                <td class="p-3 text-center align-middle">
                                    <div>{{ $appt->start_at->format('M d, Y') }}</div>
                                    <div class="text-xs">
                                        {{ $appt->start_at->format('h:i A') }} - {{ $appt->end_at->format('h:i A') }}
                                    </div>
                                </td>

                                <td class="p-3 text-center align-middle">
                                    <div class="font-medium">{{ $appt->customer->name }}</div>
                                    <div class="text-xs">{{ $appt->customer->email }}</div>
                                </td>

                                <td class="p-3 text-center align-middle">
                                    <div class="font-medium">{{ $appt->service->name }}</div>
                                    <div class="text-xs">{{ $appt->service->category }}</div>
                                </td>

                                <td class="p-3 text-center align-middle">
                                    <span class="px-2 py-1 rounded">{{ ucfirst($appt->status) }}</span>
                                </td>

                                <td class="p-3 text-center align-middle">
                                    @if ($appt->stylist)
                                        <div class="font-medium">{{ $appt->stylist->name }}</div>
                                    @else
                                        <span>Unassigned</span>
                                    @endif
                                </td>

                                <td class="p-3 text-center align-middle">
                                    @if ($appt->status === 'pending')
                                        <form method="POST" action="{{ route('admin.appointments.approve', $appt) }}" class="space-y-2">
                                            @csrf
                                            <select name="stylist_id" class="border-gray-300 bg-white/40 backdrop-blur rounded w-full sm:w-48" required>
                                                <option value="" disabled selected>-- Select stylist --</option>
                                                @foreach($stylists as $stylist)
                                                    <option value="{{ $stylist->id }}">{{ $stylist->name }}</option>
                                                @endforeach
                                            </select>

                                            <button type="submit" class="px-3 py-2 bg-[#5a0a0a] text-white rounded w-full sm:w-48">
                                                Approve & Assign
                                            </button>
                                        </form>
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="6">No appointments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
