<x-guest-layout>
    <style>
        .card {
            width: 100vw;
            height: 100vh;
            border-radius: 0;
            overflow: hidden;
            position: relative;
            background: #fff;
        }

        .panel {
            position: absolute;
            top: 0; bottom: 0;
            left: 0;
            width: 70%;
            transition: transform 650ms ease, background 650ms ease, border-radius 650ms ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .panel-login {
            background: linear-gradient(180deg, #f7d2dc 0%, #ff9bb2 100%);
            border-radius: 0 30px 30px 0;
            transform: translateX(0);
        }

        .is-register .panel {
            transform: translateX(43%);
            background: linear-gradient(180deg, #c86374 0%, #6f0b16 100%);
            border-radius: 30px 0 0 30px;
        }

        .forms {
            position: absolute;
            top: 0; bottom: 0;
            left: 0; right: 0;
            display: flex;
        }

        .pane {
            width: 30%;
            padding: 30px 80px;
            transition: transform 650ms ease, opacity 350ms ease;
        }

        .login-pane {
            margin-left: auto;
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
            padding: 150px 80px;
        }

        .register-pane {
            opacity: 0;
            transform: translateX(-14px);
            pointer-events: none;
        }

        .is-register .login-pane {
            opacity: 0;
            transform: translateX(14px);
            pointer-events: none;
        }
        .is-register .register-pane {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
        }

        .title {
            font-weight: 900;
            letter-spacing: .10em;
            color: #5a0a0a;
            text-align: center;
            font-size: 35px;
        }

        .inp {
            width: 100%;
            height: 50px;
            border: 1px solid #c8a3ab;
            border-radius: 10px;
            padding: 10px 12px;
            outline: none;
            font-size: 13px;
        }
        .lbl {
            font-size: 14px;
            color: #5a0a0a;
            font-weight: 700;
            
        }

        .btn-main {
            width: 160px;
            height: 45px;
            border-radius: 999px;
            background: #7a0f0f;
            color: white;
            font-weight: 800;
            letter-spacing: .08em;
            font-size: 15px;
            margin: 0 auto;
            display: block;
        }

        .btn-main:hover {
            opacity: 80%;
        }

        .small-link {
            font-size: 13px;
            color: #7a0f0f;
            text-decoration: underline;
            font-weight: 700;
        }

        .muted {
            font-size: 10px;
            color: #7a0f0f;
            text-align:center;
            margin-top: 16px;
        }

        @media (max-width: 900px) {
            .card {
                height: auto;
                min-height: 100vh;
            }

            .panel {
                position: relative;
                width: 100%;
                height: 35vh;
                border-radius: 0 0 30px 30px;
                transform: none;
            }

            .is-register .panel {
                transform: none;
                border-radius: 0 0 30px 30px;
            }

            .forms {
                position: relative;
                flex-direction: column;
                height: auto;
            }

            .pane {
                width: 100%;
                padding: 24px;
            }

            .login-pane,
            .register-pane {
                margin-left: 0;
                padding: 32px 24px 48px;
            }
        }
    </style>

    @php
        $initialMode = request()->routeIs('register') ? 'register' : request('mode', 'login');
        $isRegister = $initialMode === 'register';
    @endphp

    <div class="h-screen w-screen bg-[#0f0f10]">
        <div id="authRoot" class="card {{ $isRegister ? 'is-register' : '' }}">

            <div class="panel panel-login" id="panel">
                <div class="text-center">
                    <div class="w-[260px] h-[260px] mx-auto flex items-center justify-center rounded-2xl">
                        <img src="images/register-logo.svg" alt="Logo">
                    </div>
                </div>
            </div>

            <div class="forms">
                <div class="pane register-pane">
                    <div class="title">REGISTER</div>

                    <form class="mt-2 space-y-2" method="POST" action="{{ route('register') }}">
                        @csrf

                        <div>
                            <div class="lbl">Name</div>
                            <input class="inp mt-1" type="text" name="name" value="{{ old('name') }}" required>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <div class="lbl">Email</div>
                            <input class="inp mt-1" type="email" name="email" value="{{ old('email') }}" required>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <div class="lbl">Account Type</div>
                            <select class="inp mt-1" name="role" required>
                                <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Select account type --</option>
                                <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                                <option value="stylist" {{ old('role') === 'stylist' ? 'selected' : '' }}>Stylist</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                        <div>
                            <div class="lbl">Password</div>
                            <input class="inp mt-1" type="password" name="password" required>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <div class="lbl">Confirm Password</div>
                            <input class="inp mt-1" type="password" name="password_confirmation" required>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <button class="btn-main mt-6" type="submit">REGISTER</button>

                        <div class="muted">
                            Already have an account?
                            <button type="button" id="toLogin" class="small-link">SIGN IN HERE!</button>
                        </div>
                    </form>
                </div>

                <div class="pane login-pane">
                    <div class="title">LOGIN</div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form class="mt-2 space-y-4" method="POST" action="{{ route('login') }}">
                        @csrf

                        <div>
                            <div class="lbl">Email</div>
                            <input class="inp mt-1" type="email" name="email" value="{{ old('email') }}" required autofocus>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <div class="lbl">Password</div>
                            <input class="inp mt-1" type="password" name="password" required>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex justify-end">
                            @if (Route::has('password.request'))
                                <a class="small-link" href="{{ route('password.request') }}">Forgot Password?</a>
                            @endif
                        </div>

                        <button class="btn-main mt-6" type="submit">LOG IN</button>

                        <div class="muted">
                            Don’t have an account?
                            <button type="button" id="toRegister" class="small-link">REGISTER HERE!</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        const root = document.getElementById('authRoot');
        const toRegister = document.getElementById('toRegister');
        const toLogin = document.getElementById('toLogin');

        const logoText = document.getElementById('logoText');
        const brandTop = document.getElementById('brandTop');
        const brandBot = document.getElementById('brandBot');

        function setMode(mode) {
            if (mode === 'register') {
                root.classList.add('is-register');
                logoText.className = 'font-extrabold tracking-[.20em] text-white/90';
                brandTop.className = 'mt-4 font-extrabold tracking-[.25em] text-white/95';
                brandBot.className = 'font-extrabold tracking-[.25em] text-white/95';
            } else {
                root.classList.remove('is-register');
                logoText.className = 'font-extrabold tracking-[.20em] text-[#5a0a0a]';
                brandTop.className = 'mt-4 font-extrabold tracking-[.25em] text-[#5a0a0a]';
                brandBot.className = 'font-extrabold tracking-[.25em] text-[#5a0a0a]';
            }

            const url = new URL(window.location.href);
            url.searchParams.set('mode', mode);
            window.history.replaceState({}, '', url.toString());
        }

        toRegister?.addEventListener('click', () => setMode('register'));
        toLogin?.addEventListener('click', () => setMode('login'));

        @if ($errors->has('name') || $errors->has('role') || $errors->has('password_confirmation'))
            setMode('register');
        @endif
    </script>
</x-guest-layout>
