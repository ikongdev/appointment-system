<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome Page</title>
    <link rel="icon" type="image/svg" href="images/flower-logo.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-b from-[#f7d2dc] to-[#ff9bb2] text-[#5a0a0a]">
    <style>
        .nav-link {
            color: #5a0a0a;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .nav-link:hover{
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .nav-link.active {
            background-color: #7a0f0f;
            color: white;
        }

        .reveal {
            opacity: 0;
            transform: translateY(16px);
            transition: opacity 700ms ease, transform 700ms ease;
            will-change: opacity, transform;
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* optional: respect reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .reveal {
            transition: none;
            transform: none;
            }
        }
    </style>

    <header class="sticky top-0 z-50 bg-white/40 backdrop-blur border-b border-white/40">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="flex items-center gap-3">
                    <img src="images/main-logo.svg" class="w-40 h-12"/>
                </div>
            </a>

            <nav class="hidden md:flex flex-wrap items-center justify-center gap-4 tracking-widest text-xs sm:text-sm font-bold w-full md:w-auto md:flex-1 md:justify-center order-3 md:order-none">
                <a href="#home" class="nav-link px-2 py-2 rounded-full">HOME</a>
                <a href="#services" class="nav-link px-2 py-2 rounded-full">SERVICES</a>
                <a href="#about" class="nav-link px-2 py-2 rounded-full">ABOUT US</a>
                <a href="#contact" class="nav-link px-2 py-2 rounded-full">CONTACT</a>
            </nav>

            <div class="flex items-center gap-2 order-2 md:order-none">
                @auth
                    <a href="{{ url(auth()->user()->role . '/dashboard') }}"
                       class="px-4 py-2 rounded-full bg-[#A4253A] text-white text-xs font-extrabold tracking-[.08em] hover:bg-red-900">
                        DASHBOARD
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-2 rounded-full bg-[#A4253A] text-white text-xs font-extrabold tracking-[.08em] hover:bg-red-900">
                        LOGIN
                    </a>
                @endauth
            </div>

            <button id="navToggle" class="md:hidden ml-auto inline-flex items-center justify-center p-2 rounded-md text-[#5a0a0a] hover:bg-white/60" aria-label="Toggle navigation" aria-expanded="false">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div id="navMobile" class="hidden w-full md:hidden border-t border-white/40 pt-3 pb-2">
                <div class="flex flex-col items-center gap-2 tracking-widest text-xs font-bold">
                    <a href="#home" class="nav-link px-3 py-2 rounded-full">HOME</a>
                    <a href="#services" class="nav-link px-3 py-2 rounded-full">SERVICES</a>
                    <a href="#about" class="nav-link px-3 py-2 rounded-full">ABOUT US</a>
                    <a href="#contact" class="nav-link px-3 py-2 rounded-full">CONTACT</a>
                </div>
            </div>
        </div>
    </header>

    <section id="home" class="reveal min-h-screen max-w-6xl mx-auto mt-0 px-4">
        <div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-black tracking-[.20em] leading-tight">
                        BEAUTÈ LOUNGE<br/>APPOINTMENT<br/>BOOKING
                    </h1>

                    <p class="mt-4 text-md text-[#7a0f0f] font-semibold tracking-wider max-w-lg">
                        An all-in-one platform that simplifies booking, organizes schedules, and delivers a better beauty experience.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('register') }}"
                           class="h-10 px-5 py-3 rounded-md bg-[#7a0f0f] text-white text-xs font-extrabold tracking-[.08em] hover:opacity-90">
                            REGISTER NOW
                        </a>
                        @guest
                            @if (config('demo.login_enabled'))
                                <form method="POST" action="{{ route('demo.login') }}">
                                    @csrf
                                    <button type="submit"
                                            class="h-10 px-5 rounded-md border border-[#7a0f0f] text-[#7a0f0f] text-xs font-extrabold tracking-[.08em] hover:bg-white/40">
                                        Try as Customer
                                    </button>
                                </form>
                            @endif
                        @endguest
                        <a href="#services"
                           class="h-10 px-5 py-3 rounded-md bg-[#A8A7A7] border-white text-[#ffffff] text-xs font-extrabold tracking-[.08em] hover:opacity-50">
                            SERVICES OFFERED
                        </a>
                    </div>
                </div>

                <div class="flex justify-center md:justify-end md:ml-16 w-full h-full">
                        <img src="images/girlie.svg" alt="girlie" class="max-w-full h-auto">
                </div>

            </div>
        </div>
    </section>

    <section id="services" class="reveal min-h-screen max-w-6xl mx-auto px-4 py-8">
        
        <div class="bg-gradient-to-b from-[#C96378] to-[#76111B] rounded-3xl p-8 shadow-[0_25px_60px_rgba(0,0,0,.20)]">
                <div class="grid grid-cols-1 md:grid-cols-1 gap-8 justify-items-start mx-4 mb-6">
                    <h2 class="text-center text-4xl font-black tracking-[.12em] text-white">SERVICES</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="flex flex-col gap-2 items-center min-h-[320px] w-full bg-white/55 backdrop-blur rounded-2xl p-5">
                        <img class="w-[90px] h-[80px]" src="images/hair.svg" alt="logo">

                        <h2 class="text-xl font-black tracking-[.12em]">HAIR</h2>

                        <p class="text-center tracking-[.12em]">
                            Basic Haircut <br>
                            Women’s Haircut<br>
                            Men’s<br>
                            Haircut Kids<br>
                            Haircut<br>
                            Hair Coloring (Full)<br>
                            Hair Rebonding<br>
                            Bridal Hair & Makeup
                        </p>
                    </div>

                    <div class="flex flex-col items-center min-h-[320px] w-full bg-white/55 backdrop-blur rounded-2xl p-5">
                        <img class="w-[90px] h-[75px]" src="images/nails.svg" alt="logo">

                        <h2 class="text-xl font-black tracking-[.12em]">NAILS</h2>

                        <p class="text-center tracking-[.12em] p-4">Manicure <br>
                            Pedicure<br>
                            Mani & Pedi Package<br>
                            Gel Polish Application<br>
                            Nail Art (Basic)
                        </p>
                    </div>

                    <div class="flex flex-col items-center min-h-[320px] w-full bg-white/55 backdrop-blur rounded-2xl p-5">
                        
                        <img class="w-[90px] h-[73px]" src="images/spa.svg" alt="logo">

                        <h2 class="text-xl font-black tracking-[.12em]">SPA</h2>
                        <p class="text-center tracking-[.12em] p-7">
                            Facial Cleaning<br>
                            Facial with Mask<br>
                            Foot Spa<br>
                            Full Body Massage<br>
                            Back Massage
                        </p>
                    </div>
                </div>
        </div>
    </section>

    <section id="about" class="reveal min-h-screen max-w-6xl mx-auto px-4">
        <h2 class="text-center text-3xl font-black tracking-[.12em]">ABOUT US</h2>
        <p class="mt-6 text-center">Schedule salon services and manage appointments in one place.</p>
    </section>

    <section id="contact" class="reveal max-w-6xl mx-auto mt-12 md:mt-20 px-4 py-10">
        <h2 class="text-center text-3xl font-black tracking-[.12em]">CONTACT US</h2>
        <p class="mt-6 text-center">Contact information is currently unavailable.</p>
    </section>

    <footer class="py-6 text-center text-xs text-[#ffff] font-semibold bg-[#5a0a0a] backdrop-blur border-b border-white/40">
        © {{ date('Y') }} © BEAUTÈ LOUNGE. ALL RIGHTS RESERVED.
    </footer>

    <script>
    const mobileMenu = document.getElementById('navMobile');
    const navToggle = document.getElementById('navToggle');

    if (navToggle && mobileMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', isOpen);
            navToggle.setAttribute('aria-expanded', (!isOpen).toString());
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            const target = document.querySelector(this.getAttribute('href'));
            if (!target) return;

            const yOffset = -80; // adjust for navbar height
            const y = target.getBoundingClientRect().top + window.pageYOffset + yOffset;

            window.scrollTo({
                top: y,
                behavior: 'smooth'
            });
        });
    });

    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    function setActiveLink() {
        let currentSection = '';

        const nearBottom = (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 5);
        if (nearBottom) {
            currentSection = 'contact';
        } else {
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 140; // tweak offset
                const sectionHeight = section.offsetHeight;

                if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                    currentSection = section.getAttribute('id');
                }
            });
        }

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${currentSection}`) {
                link.classList.add('active');
            }
        });
    }

    window.addEventListener('scroll', setActiveLink);
    window.addEventListener('load', setActiveLink);

    document.addEventListener('DOMContentLoaded', () => {
        const elements = document.querySelectorAll('.reveal');

        const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            // optional: animate once only
            obs.unobserve(entry.target);
            }
        });
        }, {
        threshold: 0.15,           // how much visible before triggering
        rootMargin: '0px 0px -10% 0px' // trigger a bit earlier
        });

        elements.forEach(el => observer.observe(el));
    });
    </script>
</body>
</html>
