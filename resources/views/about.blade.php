@extends('layouts.app')

@section('title', 'About Us — Medhaversum Gurukulam, Indore')

@section('content')
  <!-- Page Hero -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-section-sm">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
      <div class="lg:col-span-7 flex flex-col gap-gutter-md animate-hero">
        <p class="font-label text-label-lg text-light-secondary">About Medhaversum Gurukulam · Talent Gurukul</p>
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">Rooted in Calm Focus, Guided by Clinical Care</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">Founded in Khatiwala Tank, Indore, Medhaversum Gurukulam brings together structured cognitive training and pediatric developmental care under one roof—helping children ages 2 to 16 discover lasting confidence.</p>
      </div>
      <div class="lg:col-span-5 animate-hero-delay">
        <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-center gap-gutter-lg hover-card">
          <img src="{{ asset('images/emblem.png') }}" alt="Medhaversum Gurukulam official crest" class="w-24 h-24 rounded-lg object-contain bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xs shrink-0">
          <div class="flex flex-col gap-gutter-xs">
            <p class="font-headline text-title-lg text-light-primary">हर मन में एक नया ब्रह्मांड।</p>
            <p class="font-body text-body-md text-light-on-surface-variant">In every young mind lives a universe of untapped focus, creativity, and resilience waiting for the right guidance.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Founder & Clinical Director -->
  <section class="bg-light-surface-container-low border-y border-light-outline-variant py-section-sm md:py-section">
    <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
      <div class="lg:col-span-5">
        <figure class="rounded-xl overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm max-w-md mx-auto lg:max-w-none">
          <img src="{{ asset('images/dr-mahesh-sahu.png') }}" alt="Dr. Mahesh Sahu (PT), Founder and Clinical Director of Medhaversum Gurukulam" class="w-full aspect-[4/5] object-cover object-top rounded-lg">
          <figcaption class="px-gutter-sm pt-gutter-sm pb-gutter-xs flex items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-sm text-light-primary">Dr. Mahesh Sahu (PT)</span>
            <span class="font-mono text-mono-sm text-light-secondary tabular-nums">20+ yrs clinical practice</span>
          </figcaption>
        </figure>
      </div>

      <div class="lg:col-span-7 flex flex-col gap-gutter-md animate-hero">
        <span class="font-label text-label-lg text-light-secondary">Founder &amp; Lead Specialist</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Dr. Mahesh Sahu (PT)</h2>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">With over two decades of hands-on clinical experience in pediatric physiotherapy, sensory integration, and cognitive skill coaching, Dr. Mahesh Sahu established Medhaversum Gurukulam to bridge clinical precision with everyday learning.</p>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Parents across Indore know his calm, observational approach: rather than rushing a child into standardized drills, every journey begins with understanding how the child processes sight, sound, movement, and attention.</p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-sm">
          <div class="p-gutter-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-headline text-headline-md text-light-primary tabular-nums">20+ yrs</p>
            <p class="font-label text-label-sm text-light-on-surface-variant mt-gutter-xs">Clinical &amp; Pediatric Care</p>
          </div>
          <div class="p-gutter-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-headline text-headline-md text-light-primary tabular-nums">2–16 yrs</p>
            <p class="font-label text-label-sm text-light-on-surface-variant mt-gutter-xs">Age-Matched Pathways</p>
          </div>
          <div class="p-gutter-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-headline text-headline-md text-light-primary tabular-nums">4–6 Kids</p>
            <p class="font-label text-label-sm text-light-on-surface-variant mt-gutter-xs">Small Guided Batches</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- The Four Pillars -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
    <div class="max-w-2xl mb-gutter-xl">
      <span class="font-label text-label-lg text-light-secondary">Our Gurukulam Philosophy</span>
      <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary mt-gutter-xs">Four Pillars of Child Development</h2>
      <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">Every curriculum module at our Khatiwala Tank center balances measurable cognitive habits with emotional steadiness.</p>
    </div>

    <div class="reveal grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
      <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex items-center justify-between gap-gutter-sm">
          <h3 class="font-title text-title-lg text-light-primary">01 · Mindfulness &amp; Emotional Calm</h3>
          <span class="material-symbols-outlined text-[24px] text-light-secondary" aria-hidden="true">self_improvement</span>
        </div>
        <p class="font-body text-body-md text-light-on-surface-variant">Guided breathing, sensory settling, and calm classroom routines help anxious or restless learners feel grounded before cognitive exercises begin.</p>
      </article>

      <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex items-center justify-between gap-gutter-sm">
          <h3 class="font-title text-title-lg text-light-primary">02 · Deep Focus &amp; Attention</h3>
          <span class="material-symbols-outlined text-[24px] text-light-secondary" aria-hidden="true">center_focus_strong</span>
        </div>
        <p class="font-body text-body-md text-light-on-surface-variant">Progressive midbrain and visual-tracking tasks lengthen sustained attention spans, helping school-age children stay present during study and exams.</p>
      </article>

      <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex items-center justify-between gap-gutter-sm">
          <h3 class="font-title text-title-lg text-light-primary">03 · Creativity &amp; Visual Recall</h3>
          <span class="material-symbols-outlined text-[24px] text-light-secondary" aria-hidden="true">palette</span>
        </div>
        <p class="font-body text-body-md text-light-on-surface-variant">Photographic memory techniques and right-brain visualization turn dry textbook facts into vivid mental imagery children enjoy recalling.</p>
      </article>

      <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex items-center justify-between gap-gutter-sm">
          <h3 class="font-title text-title-lg text-light-primary">04 · Holistic Motor &amp; Milestone Care</h3>
          <span class="material-symbols-outlined text-[24px] text-light-secondary" aria-hidden="true">accessibility_new</span>
        </div>
        <p class="font-body text-body-md text-light-on-surface-variant">For younger learners and children needing motor or sensory support, clinical physiotherapy milestones ensure physical readiness supports mental growth.</p>
      </article>
    </div>
  </section>

  <!-- Visit Our Center -->
  <section class="bg-light-surface-container-low border-t border-light-outline-variant py-section-sm md:py-section">
    <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl">
      <div class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg md:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-7 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-lg text-light-secondary">Visit Our Indore Center</span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Meet Dr. Mahesh Sahu in Khatiwala Tank</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">584-C / 562 Khatiwala Tank, Near Brilliant School, Indore, Madhya Pradesh 452001 · Mon–Sat · 09:00 AM – 08:00 PM</p>
          <p class="font-mono text-mono-sm text-light-primary pt-gutter-xs">Phone &amp; WhatsApp: +91 98933 62477</p>
        </div>
        <div class="lg:col-span-5 flex flex-wrap lg:justify-end gap-gutter-md">
          <a href="{{ route('home') }}#book" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90">
            <span>Book Free Assessment</span>
          </a>
          <a href="{{ route('faqs') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
            <span>Read Parent FAQs</span>
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
