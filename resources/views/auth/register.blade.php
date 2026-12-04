<x-guest-layout>
    <div class="h-screen w-screen bg-[#0f0f10]">
        <div class="h-full w-full bg-white overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-[40%_60%] h-full w-full">
                <div class="flex items-center justify-center">
                    <div class="w-full max-w-xl px-10 md:px-20 py-16">
                        <h1 class="text-center text-[35px] font-1000 tracking-[.10em] text-[#5a0a0a]">
                            REGISTER
                        </h1>

                        <form method="POST" action="{{ route('register') }}" class="mt-4 space-y-4">
                            @csrf

                            <div>
                                <x-input-label for="name" value="Name" class="text-[#5a0a0a] font-bold text-md" />
                                <x-text-input
                                    id="name"
                                    class="block w-full h-[45px] mt-1 border border-[#c8a3ab] rounded-[4px] text-md"
                                    type="text"
                                    name="name"
                                    :value="old('name')"
                                    required
                                    autofocus
                                    autocomplete="name"
                                />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="email" value="Email" class="text-[#5a0a0a] font-bold text-md" />
                                <x-text-input
                                    id="email"
                                    class="block w-full h-[45px] mt-1 border border-[#c8a3ab] rounded-[4px] text-md"
                                    type="email"
                                    name="email"
                                    :value="old('email')"
                                    required
                                    autocomplete="username"
                                />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="role" value="Account Type" class="text-[#5a0a0a] font-bold text-md" />
                                <select
                                    id="role"
                                    name="role"
                                    required
                                    class="block w-full h-[45px] mt-1 border border-[#c8a3ab] rounded-[3px] text-md px-3 py-2"
                                >
                                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>
                                        -- Select account type --
                                    </option>
                                    <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>
                                        Customer
                                    </option>
                                    <option value="stylist" {{ old('role') === 'stylist' ? 'selected' : '' }}>
                                        Stylist
                                    </option>
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password" value="Password" class="text-[#5a0a0a] font-bold text-md" />
                                <x-text-input
                                    id="password"
                                    class="block w-full h-[45px] mt-1 border border-[#c8a3ab] rounded-[4px] text-md"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" value="Confirm Password" class="text-[#5a0a0a] font-bold text-md" />
                                <x-text-input
                                    id="password_confirmation"
                                    class="block w-full h-[45px] mt-1 border border-[#c8a3ab] rounded-[4px] text-md"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            <button type="submit"
                                class="w-[165px] h-[40px] mx-auto block rounded-full bg-[#7a0f0f] text-white font-extrabold tracking-[.08em] text-[20px] hover:opacity-90">
                                REGISTER
                            </button>

                            <p class="text-center text-[13px] text-[#7a0f0f] mt-4">
                                Already have an account?
                                <a id="goLogin" class="font-extrabold underline" href="{{ route('login') }}">SIGN IN HERE!</a>
                            </p>
                        </form>
                    </div>
                </div>

                <div id="authPanel" class="hidden md:flex items-center justify-center
                            bg-gradient-to-b from-[#c86374] to-[#6f0b16]
                            rounded-tl-[40px] rounded-bl-[40px]">
                    <div class="text-center">
                        <div class="w-[260px] h-[260px] mx-auto flex items-center justify-center rounded-2xl">
                            <img src="images/register-logo.svg" alt="Logo">
                        </div>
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
                if (t === 'toRegister' && panel) {
                panel.classList.add('panel-enter-right');
                sessionStorage.removeItem('auth_transition');
                }

                const loginLink = document.getElementById('goLogin');
                if (loginLink) {
                loginLink.addEventListener('click', () => {
                    sessionStorage.setItem('auth_transition', 'toLogin');
                });
                }
            });
        </script>
</x-guest-layout>
