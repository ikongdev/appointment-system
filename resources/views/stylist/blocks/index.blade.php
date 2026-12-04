<x-app-layout>
    <div class="py-8 max-w-5xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-[#5a0a0a]">BLOCKED DATES</h1>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif

        <div class="mt-6 bg-white/40 backdrop-blur shadow rounded p-4">
            <div class="font-semibold mb-4">Add Block</div>

            <form method="POST" action="{{ route('stylist.blocks.store') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @csrf

                <div>
                    <x-input-label value="Start (date & time)" />
                    <x-text-input type="datetime-local" class="block w-full mt-1" name="start_at" value="{{ old('start_at') }}" required />
                    <x-input-error :messages="$errors->get('start_at')" class="mt-2" />
                </div>

                <div>
                    <x-input-label value="End (date & time)" />
                    <x-text-input type="datetime-local" class="block w-full mt-1" name="end_at" value="{{ old('end_at') }}" required />
                    <x-input-error :messages="$errors->get('end_at')" class="mt-2" />
                </div>

                <div>
                    <x-input-label value="Reason (optional)" />
                    <x-text-input class="block w-full mt-1" name="reason" value="{{ old('reason') }}" />
                    <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                </div>

                <div class="sm:col-span-3 flex justify-end">
                    <button class="px-3 py-2 bg-[#5a0a0a] text-white rounded-full" type="submit">Add Block</button>
                </div>
            </form>
        </div>

        <div class="mt-6 bg-white/40 backdrop-blur shadow rounded overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b">
                        <tr class="text-left">
                            <th class="p-3">Start</th>
                            <th class="p-3">End</th>
                            <th class="p-3">Reason</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blocks as $block)
                            <tr class="border-b">
                                <td class="p-3">{{ $block->start_at->format('M d, Y h:i A') }}</td>
                                <td class="p-3">{{ $block->end_at->format('M d, Y h:i A') }}</td>
                                <td class="p-3">{{ $block->reason ?? '-' }}</td>
                                <td class="p-3">
                                    <form method="POST" action="{{ route('stylist.blocks.destroy', $block) }}"
                                          onsubmit="return confirm('Delete this block?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-2 bg-[#5a0a0a] text-white rounded" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-3" colspan="4">No blocks yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
