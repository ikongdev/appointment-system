<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 py-10
                bg-gradient-to-b from-[#f7d2dc] to-[#ff9bb2]">

        <div class="relative w-full max-w-md">
            <img src="{{ asset('images/flower-logo.svg') }}"
                 alt="Logo"
                 class="w-36 h-36 mx-auto -mb-16 drop-shadow"
                 onerror="this.style.display='none';" />

            <div class="bg-white rounded-2xl shadow-[0_25px_60px_rgba(0,0,0,.35)] p-8 pt-14">
                <h1 class="text-center text-2xl font-black tracking-[.10em] text-[#5a0a0a]">
                    RESET PASSWORD
                </h1>

                <p class="mt-4 text-center text-xs text-[#7a0f0f]">
                    Create a new password for your account.
                </p>

                <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div>
                        <x-input-label for="email" value="Email" class="text-[#5a0a0a] font-bold text-xs" />
                        <x-text-input id="email"
                            class="block w-full mt-1 border border-[#c8a3ab] rounded-[6px] text-sm"
                            type="email" name="email" :value="old('email', $request->email)" required autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" value="New Password" class="text-[#5a0a0a] font-bold text-xs" />
                        <x-text-input id="password"
                            class="block w-full mt-1 border border-[#c8a3ab] rounded-[6px] text-sm"
                            type="password" name="password" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Confirm Password" class="text-[#5a0a0a] font-bold text-xs" />
                        <x-text-input id="password_confirmation"
                            class="block w-full mt-1 border border-[#c8a3ab] rounded-[6px] text-sm"
                            type="password" name="password_confirmation" required />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit"
                        class="w-full h-[45px] py-2 rounded-lg bg-[#7a0f0f] text-white font-extrabold tracking-[.08em] text-sm hover:opacity-90">
                        RESET PASSWORD
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
