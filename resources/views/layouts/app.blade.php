<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Medhaversum Gurukulam — Cognitive Training & Child Development, Indore')</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'gold-accent': '#B78939',
            'success': '#1B6B46',
            'on-success': '#FFFFFF',
            'warning': '#8F5A00',
            'on-warning': '#FFFFFF',
            'error': '#BA1A1A',
            'on-error': '#FFFFFF',
            'light-primary': '#0D2252',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#EEF0FF',
            'light-on-primary-container': '#0D2252',
            'light-secondary': '#7E5705',
            'light-on-secondary': '#FFFFFF',
            'light-secondary-container': '#FFEEDA',
            'light-on-secondary-container': '#432C00',
            'light-surface': '#FBF9F5',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F5F3EF',
            'light-surface-container': '#EFEEEA',
            'light-surface-container-high': '#EAE8E4',
            'light-on-surface': '#1B1C1A',
            'light-on-surface-variant': '#45464F',
            'light-outline': '#757680',
            'light-outline-variant': '#C5C6D0',
            'dark-primary': '#B3C5FF',
            'dark-on-primary': '#1B2E5E',
            'dark-primary-container': '#0D2252',
            'dark-on-primary-container': '#DBE1FF',
            'dark-secondary': '#F3BE68',
            'dark-on-secondary': '#432C00',
            'dark-secondary-container': '#604100',
            'dark-on-secondary-container': '#FFEEDA',
            'dark-surface': '#131412',
            'dark-surface-container-lowest': '#0E0E0C',
            'dark-surface-container-low': '#1B1C1A',
            'dark-surface-container': '#1F201E',
            'dark-surface-container-high': '#2A2A28',
            'dark-on-surface': '#E4E2DE',
            'dark-on-surface-variant': '#C5C6D0',
            'dark-outline': '#8F909A',
            'dark-outline-variant': '#45464F',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '10px',
            'md': '12px',
            'lg': '16px',
            'xl': '24px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section': '64px',
            'section-sm': '40px',
            'page-margin': '24px',
          },
          fontFamily: {
            'display': ['"Fraunces"', '"Noto Sans Devanagari"', 'serif'],
            'headline': ['"Fraunces"', '"Noto Sans Devanagari"', 'serif'],
            'title': ['"Plus Jakarta Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
            'mono': ['"JetBrains Mono"', 'monospace'],
          },
          fontSize: {
            'display-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.4px', fontWeight: '700' }],
            'display-md': ['30px', { lineHeight: '38px', letterSpacing: '-0.3px', fontWeight: '700' }],
            'display-sm': ['24px', { lineHeight: '32px', letterSpacing: '-0.2px', fontWeight: '600' }],
            'display-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '-0.2px', fontWeight: '700' }],
            'headline-lg': ['28px', { lineHeight: '36px', letterSpacing: '-0.2px', fontWeight: '600' }],
            'headline-lg-mobile': ['22px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
            'headline-md': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
            'title-lg': ['17px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'title-md': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
            'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'body-lg': ['15px', { lineHeight: '23px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '21px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '19px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['13px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-sm': ['11px', { lineHeight: '15px', letterSpacing: '0.2px', fontWeight: '500' }],
            'mono-sm': ['11px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
          },
          transitionDuration: {
            'state-change': '150ms',
            'surface-enter': '240ms',
          },
          transitionDelay: {
            'state-change': '0ms',
            'surface-enter': '0ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500&family=Noto+Sans+Devanagari:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }

    /* Ensure active filter tabs always maintain high contrast */
    .program-tab[aria-selected="true"],
    .faq-tab[aria-selected="true"] {
      background-color: #0D2252 !important;
      color: #FFFFFF !important;
    }
    .program-tab[aria-selected="false"],
    .faq-tab[aria-selected="false"] {
      background-color: transparent !important;
      color: #45464F !important;
    }
    .program-tab *,
    .faq-tab * {
      color: inherit !important;
    }

    /* Smooth Scroll-Reveal & Micro-Interactions */
    @keyframes heroFadeUp {
      from { opacity: 0; transform: translateY(18px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes gentleFloat {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-6px); }
    }
    @keyframes chatPopIn {
      from { opacity: 0; transform: translateY(12px) scale(0.97); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .animate-hero {
      animation: heroFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .animate-hero-delay {
      animation: heroFadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.14s both;
    }
    .animate-float-slow {
      animation: gentleFloat 6s ease-in-out infinite;
    }
    .animate-chat-in {
      animation: chatPopIn 0.22s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .reveal {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }
    .reveal-delay-1 { transition-delay: 80ms; }
    .reveal-delay-2 { transition-delay: 160ms; }
    .reveal-delay-3 { transition-delay: 240ms; }

    .hover-card {
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease;
    }
    .hover-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 28px -10px rgba(13, 34, 82, 0.14);
      border-color: #B78939;
    }

    @media (prefers-reduced-motion: reduce) {
      .animate-hero, .animate-hero-delay, .animate-float-slow, .animate-chat-in { animation: none !important; }
      .reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
      .hover-card:hover { transform: none !important; }
    }
  </style>
  @stack('head')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <header id="site-header" class="sticky top-0 z-40 bg-light-surface/95 backdrop-blur-sm border-b border-light-outline-variant transition-shadow duration-300">
      <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-gutter-md flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm md:gap-gutter-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary rounded-md">
          <img src="{{ asset('images/emblem.png') }}" alt="Medhaversum Gurukulam emblem" class="w-10 h-10 md:w-11 md:h-11 rounded-md object-contain shrink-0">
          <div class="flex flex-col">
            <span class="font-headline text-title-lg text-light-primary leading-tight">Medhaversum Gurukulam</span>
            <span class="font-mono text-mono-sm text-light-on-surface-variant">Khatiwala Tank, Indore</span>
          </div>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-gutter-lg">
          <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('home') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">Home</a>
          <a href="{{ route('programs') }}" @if(request()->routeIs('programs')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('programs') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">Programs</a>
          <a href="{{ route('classes') }}" @if(request()->routeIs('classes')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('classes') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">Classes</a>
          <a href="{{ route('gallery') }}" @if(request()->routeIs('gallery')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('gallery') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">Gallery</a>
          <a href="{{ route('blogs') }}" @if(request()->routeIs('blogs*')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('blogs*') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">Blogs</a>
          <a href="{{ route('plans') }}" @if(request()->routeIs('plans')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('plans') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">Plans</a>
          <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('about') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">About Us</a>
          <a href="{{ route('faqs') }}" @if(request()->routeIs('faqs')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('faqs') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">FAQs</a>
          <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif class="font-label text-label-lg {{ request()->routeIs('contact') ? 'text-light-primary border-b-2 border-light-secondary pb-0.5' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change' }}">Contact</a>
          <a href="{{ route('contact') }}#book" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            <span>Book Free Assessment</span>
          </a>
        </nav>

        <!-- Mobile Menu Button -->
        <button id="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav-drawer" aria-label="Toggle navigation menu" class="md:hidden w-10 h-10 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
        </button>
      </div>

      <!-- Mobile Navigation Drawer -->
      <div id="mobile-nav-drawer" hidden class="md:hidden border-t border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-md">
        <nav aria-label="Mobile navigation" class="flex flex-col gap-gutter-sm">
          <a href="{{ route('home') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('home') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Home</a>
          <a href="{{ route('programs') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('programs') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Programs</a>
          <a href="{{ route('classes') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('classes') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Online &amp; Offline Classes</a>
          <a href="{{ route('gallery') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('gallery') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Photo Gallery</a>
          <a href="{{ route('blogs') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('blogs*') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Blogs</a>
          <a href="{{ route('plans') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('plans') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Plans &amp; Process</a>
          <a href="{{ route('about') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('about') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">About Us</a>
          <a href="{{ route('faqs') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('faqs') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">FAQs</a>
          <a href="{{ route('contact') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('contact') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Contact</a>
          <a href="{{ route('policies') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('policies') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Privacy Policy &amp; Terms</a>
          <a href="{{ route('protocols') }}" class="px-gutter-sm py-2 rounded-md font-label text-label-lg {{ request()->routeIs('protocols') ? 'bg-light-primary-container text-light-primary' : 'text-light-on-surface-variant' }}">Student Protocols</a>
          <a href="{{ route('contact') }}#book" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg">
            <span>Book Free Assessment</span>
          </a>
        </nav>
      </div>
    </header>

    <main id="top" class="flex-1">
      @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-light-primary text-light-on-primary py-gutter-xl">
      <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
          <div class="flex items-center gap-gutter-md">
            <img src="{{ asset('images/emblem.png') }}" alt="Medhaversum Gurukulam logo" class="w-11 h-11 rounded-md object-contain bg-light-surface-container-lowest p-0.5 shrink-0">
            <div>
              <p class="font-headline text-title-lg text-light-on-primary">Medhaversum Gurukulam</p>
              <p class="font-label text-label-sm text-light-primary-container">A Universe of Infinite Potential · हर मन में एक नया ब्रह्मांड।</p>
            </div>
          </div>
          <p class="font-body text-body-md text-light-primary-container/90 pt-gutter-xs">
            Cognitive training &amp; pediatric developmental care led by Dr. Mahesh Sahu (PT) in Khatiwala Tank, Indore.
          </p>
        </div>

        <nav aria-label="Footer navigation" class="md:col-span-3 flex flex-col gap-gutter-xs">
          <p class="font-label text-label-lg text-light-on-primary mb-1">Explore</p>
          <a href="{{ route('home') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Home</a>
          <a href="{{ route('programs') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Programs &amp; Curriculum</a>
          <a href="{{ route('classes') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Online &amp; Offline Classes</a>
          <a href="{{ route('gallery') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Photo Gallery</a>
          <a href="{{ route('blogs') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Blogs</a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Plans &amp; How We Work</a>
          <a href="{{ route('about') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">About Us</a>
          <a href="{{ route('faqs') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">FAQs</a>
          <a href="{{ route('contact') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Contact &amp; Book</a>
          <a href="{{ route('policies') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Privacy Policy &amp; Terms</a>
          <a href="{{ route('protocols') }}" class="font-label text-label-sm text-light-primary-container hover:text-light-on-primary">Student Protocols</a>
        </nav>

        <div class="md:col-span-4 flex flex-col gap-gutter-xs">
          <p class="font-label text-label-lg text-light-on-primary mb-1">Visit &amp; Helpline</p>
          <p class="font-body text-body-md text-light-primary-container">584-C / 562 Khatiwala Tank, Near Brilliant School, Indore, MP 452001</p>
          <p class="font-mono text-mono-sm text-light-secondary-container pt-1">Mon – Sat · 09:00 AM – 08:00 PM</p>
          <a href="tel:+919893362477" class="font-mono text-mono-sm text-light-on-primary hover:underline">+91 98933 62477</a>
        </div>
      </div>
      <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl mt-gutter-lg pt-gutter-md border-t border-white/15 flex flex-wrap items-center justify-between gap-gutter-sm">
        <p class="font-label text-label-sm text-light-primary-container/80">&copy; {{ date('Y') }} Medhaversum Gurukulam (Talent Gurukul). All rights reserved.</p>
        <a href="{{ route('policies') }}" class="font-label text-label-sm text-light-primary-container/80 hover:text-light-on-primary">Privacy · Terms · Clinical Disclaimer</a>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      const toggle = document.getElementById('mobile-menu-toggle');
      const drawer = document.getElementById('mobile-nav-drawer');
      if (toggle && drawer) {
        toggle.addEventListener('click', function () {
          const expanded = toggle.getAttribute('aria-expanded') === 'true';
          toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
          drawer.hidden = expanded;
        });
      }

      // Sticky header elevation on scroll
      const header = document.getElementById('site-header');
      if (header) {
        window.addEventListener('scroll', function () {
          header.classList.toggle('shadow-md', window.scrollY > 12);
        }, { passive: true });
      }

      // Scroll-reveal observer
      const reveals = document.querySelectorAll('.reveal');
      if (reveals.length > 0 && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.1, rootMargin: '0px 0px -32px 0px' });
        reveals.forEach(function (el) { io.observe(el); });
      } else {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
      }
    })();
  </script>
  @include('partials.floating-widgets')
  @stack('scripts')
</body>
</html>
