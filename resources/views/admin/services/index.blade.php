<x-app-layout>
    <div class="py-8 max-w-5xl mx-auto px-4 text-[#5a0a0a]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-4xl font-bold text-[#5a0a0a]">SERVICE MANAGEMENT</h1>
            <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-[#5a0a0a] text-white rounded-xl">
                + ADD SERVICES
            </a>
        </div>

        @if (session('success'))
            <div 
            class="mt-4 p-3 bg-green-100 rounded relative"
            x-data="{ show: true }"
            x-show="show"
            x-transition
            >
            {{ session('success') }}
            <button
                @click="show = false"
                class="absolute top-3 right-4 text-green-700 font-bold"
            >
                ✕
            </button>
            </div>
        @endif

        @php
            $grouped = $services->groupBy('category');
        @endphp

        @forelse($grouped as $category => $items)
            <div class="mt-6">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-xl font-bold text-[#5a0a0a] tracking-wide">
                        {{ strtoupper($category) }}
                    </h2>
                    <div class="text-xs text-[#5a0a0a] font-semibold">
                        {{ $items->count() }} service(s)
                    </div>
                </div>

                <div class="bg-white/40 backdrop-blur border border-[#5a0a0a] shadow rounded overflow-hidden">
                    <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b">
                            <tr class="text-left">
                                <th class="p-3 text-center">NAME</th>
                                <th class="p-3 text-center">DURATION</th>
                                <th class="p-3 text-center">PRICE</th>
                                <th class="p-3 text-center">ACTIVE</th>
                                <th class="p-3 text-center">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $service)
                                <tr class="border-b">
                                    <td class="p-3 text-center align-middle">{{ $service->name }}</td>
                                    <td class="p-3 text-center align-middle">{{ $service->duration_minutes }} min</td>
                                    <td class="p-3 text-center align-middle">₱{{ number_format($service->price, 2) }}</td>
                                    <td class="p-3 text-center align-middle">{{ $service->is_active ? 'Yes' : 'No' }}</td>

                                    <td class="p-3 text-center align-middle">
                                        <div class="flex flex-col gap-2 items-center">
                                            <a class="w-full sm:w-[90px] py-2 bg-white/40 backdrop-blur border border-[#5a0a0a] rounded-xl"
                                            href="{{ route('admin.services.edit', $service) }}">
                                                UPDATE
                                            </a>
                                                <x-danger-button
                                                    class="w-full sm:w-[90px] justify-center"
                                                    x-data
                                                    x-on:click.prevent="
                                                        $dispatch('open-modal', 'delete-service');
                                                        $dispatch('set-delete-id', {{ $service->id }});
                                                    "
                                                >
                                                    Delete
                                                </x-danger-button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="mt-6 bg-white/40 backdrop-blur border border-[#5a0a0a] shadow rounded p-4">
                No services yet.
            </div>
        @endforelse

            <x-modal name="delete-service">
                <div class="flex justify-center">
                    <img class="w-[120px] h-[120px]" src="../images/flower-logo.svg" alt="">
                </div>
                <form
                    method="POST"
                    action=""
                    x-data="{ action: '' }"
                    x-on:set-delete-id.window="
                        action = '/admin/services/' + $event.detail
                    "
                    x-bind:action="action"
                    class="p-6"
                >
                    @csrf
                    @method('DELETE')

                    <h2 class="text-lg text-center font-semibold text-gray-900">
                        This will permanently delete the service.
                    </h2>

                    <p class="mt-2 text-sm text-center text-gray-600">
                        Do you want to continue?
                    </p>

                    <div class="mt-6 flex justify-center gap-2">
                        <x-secondary-button
                            x-on:click="$dispatch('close-modal', 'delete-service')"
                        >
                            Cancel
                        </x-secondary-button>

                        <x-danger-button>
                            Delete
                        </x-danger-button>
                    </div>
                </form>
            </x-modal>
    </div>
</x-app-layout>
