<x-app-layout>
    <div class="py-8 max-w-5xl mx-auto px-4 text-[#5a0a0a]">
        <h1 class="text-4xl font-bold text-[#5a0a0a]">ADMIN MANAGEMENT</h1>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif

        <div class="mt-6 bg-white/40 backdrop-blur shadow rounded-lg p-9">
            <div class="font-semibold mb-4 text-lg">Create Admin Account</div>

            <form class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-5" method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div>
                    <x-input-label value="Name" />
                    <x-text-input class="block w-full mt-1" name="name" value="{{ old('name') }}" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label value="Email" />
                    <x-text-input type="email" class="block w-full mt-1" name="email" value="{{ old('email') }}" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label value="Password" />
                    <x-text-input type="text" class="block w-full mt-1" name="password" value="{{ old('password') }}" required />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="sm:col-span-3 flex justify-end">
                    <button class="px-4 py-2 bg-[#5a0a0a] text-white rounded" type="submit">CREATE</button>
                </div>
            </form>
        </div>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white/40 backdrop-blur shadow rounded-xl">
                <div class="p-4 font-semibold border-b">Admins</div>
                <div class="p-4 space-y-2">
                    @forelse($admins as $u)
                        <div class="flex justify-between">
                            <span>{{ $u->name }}</span>
                            <span class="text-gray-500 text-sm">{{ $u->email }}</span>
                        </div>
                    @empty
                        <div class="text-gray-500">None</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
