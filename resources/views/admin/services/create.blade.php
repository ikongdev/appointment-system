<x-app-layout>
    <div class="py-8 max-w-xl mx-auto px-4 text-[#5a0a0a]">
        <h1 class="text-center text-4xl font-bold text-[#5a0a0a]">ADD SERVICE</h1>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('admin.services.store') }}">
            @csrf

            <div>
                <x-input-label value="Name" />
                <x-text-input class="block w-full mt-1" name="name" value="{{ old('name') }}" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label value="Category" />
                <select name="category" class="block w-full mt-1 border-gray-300 rounded" required>
                    <option value="" disabled selected>-- Select category --</option>
                    <option value="Hair" {{ old('category')==='Hair'?'selected':'' }}>Hair</option>
                    <option value="Nails" {{ old('category')==='Nails'?'selected':'' }}>Nails</option>
                    <option value="Spa" {{ old('category')==='Spa'?'selected':'' }}>Spa</option>
                </select>
                <x-input-error :messages="$errors->get('category')" class="mt-2" />
            </div>

            <div>
                <x-input-label value="Duration (minutes)" />
                <x-text-input type="number" class="block w-full mt-1" name="duration_minutes" value="{{ old('duration_minutes') }}" required />
                <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
            </div>

            <div>
                <x-input-label value="Price" />
                <x-text-input type="number" step="1.00" class="block w-full mt-1" name="price" value="{{ old('price') }}" required />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <span>Active</span>
            </label>

            <div class="flex gap-2 justify-center">
                <button class="px-4 py-2 bg-[#5a0a0a] text-white rounded" type="submit">SAVE</button>
                <a class="px-4 py-2 border bg-gray-500 text-white rounded" href="{{ route('admin.services.index') }}">CANCEL</a>
            </div>
        </form>
    </div>
</x-app-layout>
