<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/40 backdrop-blur border-b border-white/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="../images/main-logo.svg" class="w-40 h-12"
                        alt="Logo"
                        onerror="
                            if (this.src.includes('../images/main-logo.svg')) {
                                this.src = '../../images/main-logo.svg';
                            } else {
                                this.onerror = null;
                                this.src = '../../../images/main-logo.svg';
                            }
                        ">
                </a>

                <div class="ml-16 hidden sm:flex items-center gap-2 text-xs font-bold">
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-2 rounded-full transition tracking-widest
                              {{ request()->routeIs('admin.dashboard') ? 'bg-[#7a0f0f] text-white' : 'text-[#5a0a0a] hover:bg-white/60' }}">
                        DASHBOARD
                    </a>

                    <a href="{{ route('admin.appointments.index') }}"
                       class="px-4 py-2 rounded-full transition tracking-widest
                              {{ request()->routeIs('admin.appointments.*') ? 'bg-[#7a0f0f] text-white' : 'text-[#5a0a0a] hover:bg-white/60' }}">
                        APPOINTMENTS
                    </a>

                    <a href="{{ route('admin.services.index') }}"
                       class="px-4 py-2 rounded-full transition tracking-widest
                              {{ request()->routeIs('admin.services.*') ? 'bg-[#7a0f0f] text-white' : 'text-[#5a0a0a] hover:bg-white/60' }}">
                        SERVICES
                    </a>

                    <a href="{{ route('admin.settings.edit') }}"
                       class="px-4 py-2 rounded-full transition tracking-widest
                              {{ request()->routeIs('admin.settings.edit') ? 'bg-[#7a0f0f] text-white' : 'text-[#5a0a0a] hover:bg-white/60' }}">
                        OPERATION HOURS SETTINGS
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="px-2 py-2 rounded-full transition tracking-widest
                              {{ request()->routeIs('admin.users.index') ? 'bg-[#7a0f0f] text-white' : 'text-[#5a0a0a] hover:bg-white/60' }}">
                        ADMIN MANAGEMENT
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown width="48">
                    <x-slot name="trigger">
                        <button
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-extrabold tracking-[.20em] transition
                        {{ request()->routeIs('profile.edit')
                            ? 'bg-[#7a0f0f] text-white'
                            : 'text-[#5a0a0a] hover:opacity-90' }}">
                            <span class="uppercase">
                                {{ Auth::user()->name }}
                            </span>
                            <!-- <svg class="h-4 w-4 fill-current opacity-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg> -->
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-[#5a0a0a] hover:bg-white/60">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-transition class="sm:hidden border-t border-white/60 bg-white/60 backdrop-blur">
        <div class="px-4 py-3 space-y-1 text-sm font-semibold tracking-widest text-[#5a0a0a]">
            <a href="{{ route('admin.dashboard') }}"
               class="block rounded-full px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-[#7a0f0f] text-white' : 'hover:bg-white/70' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.appointments.index') }}"
               class="block rounded-full px-3 py-2 {{ request()->routeIs('admin.appointments.*') ? 'bg-[#7a0f0f] text-white' : 'hover:bg-white/70' }}">
                Appointments
            </a>
            <a href="{{ route('admin.services.index') }}"
               class="block rounded-full px-3 py-2 {{ request()->routeIs('admin.services.*') ? 'bg-[#7a0f0f] text-white' : 'hover:bg-white/70' }}">
                Services
            </a>
            <a href="{{ route('admin.settings.edit') }}"
               class="block rounded-full px-3 py-2 {{ request()->routeIs('admin.settings.edit') ? 'bg-[#7a0f0f] text-white' : 'hover:bg-white/70' }}">
                Operation Hours
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="block rounded-full px-3 py-2 {{ request()->routeIs('admin.users.index') ? 'bg-[#7a0f0f] text-white' : 'hover:bg-white/70' }}">
                Admin Management
            </a>
            <a href="{{ route('profile.edit') }}"
               class="block rounded-full px-3 py-2 {{ request()->routeIs('profile.edit') ? 'bg-[#7a0f0f] text-white' : 'hover:bg-white/70' }}">
                Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left rounded-full px-3 py-2 hover:bg-white/70">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>
