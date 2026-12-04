<x-app-layout>
    <div class="py-8 max-w-xl mx-auto px-4">
        <h1 class="mb-4 text-4xl font-bold text-[#5a0a0a]">BOOK APPOINTMENT</h1>

        <div class="mt-2 text-sm text-[#5a0a0a] uppercase">
            Open days: {{ implode(', ', $settings->open_days) }} 
            <br>Hours: {{ date('g:i A', strtotime($settings->open_time)) }}
                        -
                        {{ date('g:i A', strtotime($settings->close_time)) }} |
            Slot: {{ $settings->slot_interval_minutes }} mins
        </div>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif
        <div class="mt-6 p-8 bg-white/40 backdrop-blur shadow rounded-xl">
            <form class="space-y-4" method="POST" action="{{ route('customer.book.store') }}">
            @csrf
                <div>
                    <x-input-label value="Service" />
                    <div>
                        <div class="flex flex-wrap gap-4 justify-center mb-4">
                            <label class="flex items-center gap-1 cursor-pointer">
                                <input type="radio" name="service_filter" value="Hair">
                                Hair Care
                            </label>

                            <label class="flex items-center gap-1 cursor-pointer">
                                <input type="radio" name="service_filter" value="Nails">
                                Nail Care
                            </label>

                            <label class="flex items-center gap-1 cursor-pointer">
                                <input type="radio" name="service_filter" value="Spa">
                                    Spa Care
                                </label>

                                <label class="flex items-center gap-1 cursor-pointer">
                                    <input type="radio" name="service_filter" value="all" checked>
                                    All
                                </label>
                            </div>
                        </div>

                        <select name="service_id" class="block w-full mt-1 border-gray-300 rounded" required>
                            <option value="" disabled selected>-- Select service --</option>
                            @foreach($services as $service)
                            <option
                                    value="{{ $service->id }}"
                                    data-category="{{ $service->category }}"
                                    {{ old('service_id') == $service->id ? 'selected' : '' }}
                                >
                                    [{{ $service->category }}] {{ $service->name }}
                                    ({{ $service->duration_minutes }} mins)
                                    - ₱{{ number_format($service->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('service_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Date" />
                        <x-text-input type="date" class="block w-full mt-1" name="date" value="{{ old('date') }}" required />
                        <x-input-error :messages="$errors->get('date')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Time" />

                        <input type="hidden" id="time_input" name="time" value="{{ old('time') }}" required>

                        <div id="time_slots" class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div class="col-span-2 text-sm text-gray-500">
                                -- Select date & service first --
                            </div>
                        </div>

                        <x-input-error :messages="$errors->get('time')" class="mt-2" />

                        <div class="text-xs text-gray-500 mt-1">
                            Only shows times with at least one available stylist.
                        </div>
                    </div>

                    <div>
                        <x-input-label value="Notes (optional)" />
                        <textarea name="notes" class="block w-full mt-1 border-gray-300 rounded" rows="3">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                    </div>
                    
                    <div class="flex gap-3 justify-end">
                        <a 
                            href="{{ route('customer.appointments.index') }}"
                            class="px-4 py-2 bg-gray-200 text-[#5a0a0a] rounded border border-[#5a0a0a] hover:bg-gray-300">
                            Cancel
                        </a>

                        <button class="px-4 py-2 bg-[#5a0a0a] text-white rounded" type="submit">
                            Submit Booking
                        </button>
                    </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const serviceSelect = document.querySelector('select[name="service_id"]');
            const radios = document.querySelectorAll('input[name="service_filter"]');
            const allOptions = [...serviceSelect.options];
            const dateInput = document.querySelector('input[name="date"]');
            const timeSlots = document.getElementById('time_slots');
            const timeInput = document.getElementById('time_input');
            const availableSlotsUrl = @json(route('customer.available-slots'));

            function filterServices(category) {
                serviceSelect.innerHTML = '';

                serviceSelect.appendChild(allOptions[0]);

                allOptions.slice(1).forEach(option => {
                    if (
                        category === 'all' ||
                        option.dataset.category === category
                    ) {
                        serviceSelect.appendChild(option);
                    }
                });

                serviceSelect.value = '';
                resetTimeSlots('-- Select date & service first --');
            }

            radios.forEach(radio => {
                radio.addEventListener('change', () => {
                    filterServices(radio.value);
                });
            });

            function resetTimeSlots(message) {
                timeInput.value = '';
                timeSlots.innerHTML = `<div class="col-span-2 text-sm text-gray-500">${message}</div>`;
            }

            function formatTimeLabel(time24) {
                const [h, m] = time24.split(':').map(Number);
                const period = h >= 12 ? 'PM' : 'AM';
                const hours = ((h + 11) % 12) + 1;
                return `${hours}:${m.toString().padStart(2, '0')} ${period}`;
            }

            function renderSlots(slots) {
                if (!slots.length) {
                    resetTimeSlots('No available times for this date.');
                    return;
                }

                const selected = timeInput.value;
                timeSlots.innerHTML = '';

                slots.forEach((time) => {
                    const wrapper = document.createElement('label');
                    wrapper.className = 'flex items-center gap-2 rounded border border-gray-300 px-2 py-2 cursor-pointer';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.value = time;
                    checkbox.checked = time === selected;
                    checkbox.addEventListener('change', () => {
                        const checkboxes = timeSlots.querySelectorAll('input[type="checkbox"]');
                        checkboxes.forEach((cb) => {
                            if (cb !== checkbox) cb.checked = false;
                        });
                        timeInput.value = checkbox.checked ? checkbox.value : '';
                    });

                    const label = document.createElement('span');
                    label.textContent = formatTimeLabel(time);

                    wrapper.appendChild(checkbox);
                    wrapper.appendChild(label);
                    timeSlots.appendChild(wrapper);
                });
            }

            async function fetchSlots() {
                if (!serviceSelect.value || !dateInput.value) {
                    resetTimeSlots('-- Select date & service first --');
                    return;
                }

                resetTimeSlots('Loading available times...');

                const params = new URLSearchParams({
                    service_id: serviceSelect.value,
                    date: dateInput.value,
                });

                try {
                    const response = await fetch(`${availableSlotsUrl}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!response.ok) {
                        throw new Error('Request failed');
                    }
                    const data = await response.json();
                    renderSlots(data.slots || []);
                } catch (error) {
                    resetTimeSlots('Unable to load times. Please try again.');
                }
            }

            serviceSelect.addEventListener('change', fetchSlots);
            dateInput.addEventListener('change', fetchSlots);

            if (serviceSelect.value && dateInput.value) {
                fetchSlots();
            }
        });
    </script>
</x-app-layout>
