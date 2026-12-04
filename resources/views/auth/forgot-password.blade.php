<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-b from-[#FFDBE8] to-[#FF94B2] flex items-center justify-center px-4 py-10">

        <div class="relative w-full max-w-md">
            <img src="{{ asset('images/flower-logo.svg') }}"
                 alt="Logo"
                 class="w-36 h-36 mx-auto -mb-16 drop-shadow"
                 onerror="this.style.display='none';" />

            <div class="w-full max-w-md bg-white rounded-2xl shadow-[0_25px_60px_rgba(0,0,0,.45)] p-8">

                <p class="mt-4 text-center text-md text-[#7a0f0f]">
                    Forgot your password? No problem. Just let us know your email address and we will email
                    you a password reset link that will allow you to choose a new one.
                </p>

                <x-auth-session-status class="mt-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="email" value="Email" class="text-[#5a0a0a] font-bold text-md" />
                        <x-text-input id="email"
                            class="block w-full h-[50px] mt-1 border border-[#c8a3ab] rounded-[6px] text-sm"
                            type="email" name="email" :value="old('email')" required autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <button type="submit"
                        class="w-full h-[45px] py-2 rounded-lg bg-[#7a0f0f] text-white font-extrabold tracking-[.08em] text-sm hover:opacity-90">
                        EMAIL PASSWORD RESET LINK
                    </button>

                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-xs font-bold text-[#7a0f0f] underline">
                            Back to Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
