<x-guest-layout>
    <div class="h-screen w-screen bg-[#0f0f10]">
        <div class="h-full w-full bg-white rounded-none shadow-none overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-[65%_35%] h-full w-full">
                <div id="authPanel" class="hidden md:flex items-center justify-center bg-gradient-to-b from-[#FFDBE8] to-[#FF94B2] rounded-tr-[30px] rounded-br-[30px]">
                    <div class="text-center">
                        <div class="w-[280px] h-[260px] mx-auto flex items-center justify-center rounded-2xl">
                            <div>
                                <img class="h-auto max-w-full rounded-base" src="images/login-logo.svg" alt="logo">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-center">
                    <div class="w-full max-w-xl px-10 md:px-20 py-16">
                        <h1 class="text-center text-[35px] font-1000 tracking-[.10em] text-[#5a0a0a]">
                            LOGIN
                        </h1>

                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="mt-12 space-y-4">
                            @csrf

                            <div>
                                <x-input-label for="email" value="Email" class="text-[#5a0a0a] font-bold text-md" />
                                <x-text-input
                                    id="email"
                                    class="block w-full h-[50px] mt-1 border border-[#c8a3ab] rounded-[4px] text-md"
                                    type="email"
                                    name="email"
                                    :value="old('email')"
                                    required
                                    autofocus
                                    autocomplete="username"
                                />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password" value="Password" class="text-[#5a0a0a] font-bold text-md" />
                                <x-text-input
                                    id="password"
                                    class="block w-full h-[50px] mt-1 border border-[#c8a3ab] rounded-[3px] text-md"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="flex justify-end">
                                @if (Route::has('password.request'))
                                    <a class="text-[13px] font-bold text-[#7a0f0f] underline" href="{{ route('password.request') }}">
                                        Forgot Password?
                                    </a>
                                @endif
                            </div>

                            <button type="submit"
                                class="w-[150px] h-[40px] mx-auto block rounded-full bg-[#7a0f0f] text-white font-extrabold tracking-[.08em] text-[20px] hover:opacity-90">
                                LOG IN
                            </button>

                            <p class="text-center text-[13px] text-[#7a0f0f] mt-4">
                                Don’t have an account?
                                <a id="goRegister" class="font-extrabold underline" href="{{ route('register') }}">REGISTER HERE!</a>
                            </p>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .panel-enter-left { animation: panelEnterLeft .6s ease both; }
        .panel-enter-right { animation: panelEnterRight .6s ease both; }

        @keyframes panelEnterLeft {
            from { transform: translateX(-40px); opacity: .6; }
            to   { transform: translateX(0); opacity: 1; }
        }

        @keyframes panelEnterRight {
            from { transform: translateX(40px); opacity: .6; }
            to   { transform: translateX(0); opacity: 1; }
        }
        </style>

        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const panel = document.getElementById('authPanel');

            const t = sessionStorage.getItem('auth_transition');
            if (t === 'toLogin' && panel) {
            panel.classList.add('panel-enter-left');
            sessionStorage.removeItem('auth_transition');
            }

            const regLink = document.getElementById('goRegister');
            if (regLink) {
            regLink.addEventListener('click', () => {
                sessionStorage.setItem('auth_transition', 'toRegister');
            });
            }
        });
        </script>
</x-guest-layout>
