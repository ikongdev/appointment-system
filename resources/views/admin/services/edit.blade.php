<x-app-layout>
    <div class="py-8 max-w-xl mx-auto px-4">
        <h1 class="text-center text-4xl font-bold text-[#5a0a0a]">EDIT SERVICE</h1>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('admin.services.update', $service) }}">
            @csrf
            @method('PUT')

            <div>
                <x-input-label value="Name" />
                <x-text-input class="block w-full mt-1" name="name" value="{{ old('name', $service->name) }}" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label value="Category" />
                <select name="category" class="block w-full mt-1 border-gray-300 rounded" required>
                    <option value="Hair" {{ old('category', $service->category)==='Hair'?'selected':'' }}>Hair</option>
                    <option value="Nails" {{ old('category', $service->category)==='Nails'?'selected':'' }}>Nails</option>
                    <option value="Spa" {{ old('category', $service->category)==='Spa'?'selected':'' }}>Spa</option>
                </select>
                <x-input-error :messages="$errors->get('category')" class="mt-2" />
            </div>

            <div>
                <x-input-label value="Duration (minutes)" />
                <x-text-input type="number" class="block w-full mt-1" name="duration_minutes"
                              value="{{ old('duration_minutes', $service->duration_minutes) }}" required />
                <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
            </div>

            <div>
                <x-input-label value="Price" />
                <x-text-input type="number" step="0.01" class="block w-full mt-1" name="price"
                              value="{{ old('price', $service->price) }}" required />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                <span>Active</span>
            </label>

            <div class="flex gap-2 justify-center">
                <button class="px-4 py-2 bg-[#5a0a0a] text-white rounded" type="submit">UPDATE</button>
                <a class="px-4 py-2 bg-gray-500 text-white border rounded" href="{{ route('admin.services.index') }}">BACK</a>
            </div>
        </form>
    </div>
</x-app-layout>
