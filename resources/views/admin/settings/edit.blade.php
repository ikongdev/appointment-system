<x-app-layout>
    <div class="py-8 max-w-3xl mx-auto px-4">
        <h1 class="text-4xl font-bold text-[#5a0a0a] mb-7">OPERATING HOURS</h1>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif
        <div class="bg-white/40 backdrop-blur rounded-md w-full px-4 sm:px-8 pt-2 pb-6">
            <form class="mt-6 space-y-6" method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                <div class="">
                    <x-input-label value="Open Days" />
                    <div class="mt-2 grid grid-cols-2 sm:grid-cols-4 gap-2">
                        @php
                            $days = [
                                'sun' => 'Sunday',
                                'mon' => 'Monday',
                                'tue' => 'Tuesday',
                                'wed' => 'Wednesday',
                                'thu' => 'Thursday',
                                'fri' => 'Friday',
                                'sat' => 'Saturday',
                            ];
                            $selected = old('open_days', $settings->open_days ?? []);
                        @endphp

                        @foreach($days as $key => $label)
                            <label class="flex items-center gap-2 uppercase font-bold text-[#5a0a0a]">
                                <input type="checkbox" name="open_days[]" value="{{ $key }}"
                                    {{ in_array($key, $selected, true) ? 'checked' : '' }}>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('open_days')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="open_time" value="Open Time" />
                        <x-text-input id="open_time" type="time" class="block w-full mt-1"
                            name="open_time" value="{{ old('open_time', substr($settings->open_time, 0, 5)) }}" required />
                        <x-input-error :messages="$errors->get('open_time')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="close_time" value="Close Time" />
                        <x-text-input id="close_time" type="time" class="block w-full mt-1"
                            name="close_time" value="{{ old('close_time', substr($settings->close_time, 0, 5)) }}" required />
                        <x-input-error :messages="$errors->get('close_time')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="Slot Interval (minutes)" />
                        <select name="slot_interval_minutes" class="block w-full mt-1 border-gray-300 rounded" required>
                            @php $slot = (int) old('slot_interval_minutes', $settings->slot_interval_minutes); @endphp
                            <option value="15" {{ $slot === 15 ? 'selected' : '' }}>15</option>
                            <option value="30" {{ $slot === 30 ? 'selected' : '' }}>30</option>
                        </select>
                        <x-input-error :messages="$errors->get('slot_interval_minutes')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Cancel Cutoff (minutes)" />
                        <x-text-input type="number" class="block w-full mt-1"
                            name="cancel_cutoff_minutes" value="{{ old('cancel_cutoff_minutes', $settings->cancel_cutoff_minutes) }}" required />
                        <x-input-error :messages="$errors->get('cancel_cutoff_minutes')" class="mt-2" />
                        <div class="text-xs text-gray-500 mt-1">Default: 60 minutes (1 hour)</div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button class="px-4 py-2 bg-[#5a0a0a] rounded-xl text-white" type="submit">
                        SAVE CHANGES
                    </button>
                </div>
            </form>
        </div>
    </div>                     
</x-app-layout>
