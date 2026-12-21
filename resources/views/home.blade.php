@extends('layouts.app')

@section('title', 'Medhaversum Gurukulam — Cognitive Training & Child Development, Indore')

@section('content')
  <!-- Hero Section -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-section-sm">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
      <div class="lg:col-span-7 flex flex-col gap-gutter-md md:gap-gutter-lg animate-hero">
        <p class="font-label text-label-lg text-light-secondary">हर मन में एक नया ब्रह्मांड। · Talent Gurukul, Indore</p>
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">A Universe of Infinite Potential for Your Child</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">Structured cognitive training and holistic child development in Khatiwala Tank, Indore. Led by Dr. Mahesh Sahu, we help children ages 2 to 16 build calm focus, photographic recall, and developmental confidence.</p>

        <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
          <a href="#book" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            <span>Book Free Assessment</span>
          </a>
          <a href="#programs" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            <span>Explore Programs</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-5 animate-hero-delay">
        <figure class="rounded-xl overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm shadow-sm hover-card">
          <img src="{{ asset('images/hero-training.png') }}" alt="Child engaged in cognitive memory and geometric puzzle training at Medhaversum Gurukulam" class="w-full aspect-[4/3] object-cover rounded-lg">
          <figcaption class="px-gutter-sm pt-gutter-sm pb-gutter-xs flex items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-sm text-light-on-surface-variant">Small-group &amp; 1-on-1 guided sessions</span>
            <span class="font-mono text-mono-sm text-light-secondary tabular-nums">Ages 2–16 yrs</span>
          </figcaption>
        </figure>
      </div>
    </div>

    <!-- Four Core Pillars from Official Emblem -->
    <div class="reveal mt-section-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md bg-light-surface-container-low border border-light-outline-variant rounded-lg p-gutter-lg">
      <div class="flex items-center gap-gutter-md">
        <div class="w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">self_improvement</span>
        </div>
        <div>
          <p class="font-title text-title-md text-light-on-surface">Mindfulness</p>
          <p class="font-label text-label-sm text-light-on-surface-variant">Calm emotional balance</p>
        </div>
      </div>

      <div class="flex items-center gap-gutter-md">
        <div class="w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">center_focus_strong</span>
        </div>
        <div>
          <p class="font-title text-title-md text-light-on-surface">Focus</p>
          <p class="font-label text-label-sm text-light-on-surface-variant">Sustained attention span</p>
        </div>
      </div>

      <div class="flex items-center gap-gutter-md">
        <div class="w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lightbulb</span>
        </div>
        <div>
          <p class="font-title text-title-md text-light-on-surface">Creativity</p>
          <p class="font-label text-label-sm text-light-on-surface-variant">Right-brain imagination</p>
        </div>
      </div>

      <div class="flex items-center gap-gutter-md">
        <div class="w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">spa</span>
        </div>
        <div>
          <p class="font-title text-title-md text-light-on-surface">Holistic Development</p>
          <p class="font-label text-label-sm text-light-on-surface-variant">Motor &amp; cognitive care</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Holistic Transformation: Parent Pain Points, Fun With Learning, Yoga & Blindfold Activities -->
  <section class="bg-light-surface-container-low border-b border-light-outline-variant">
    <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-6 space-y-4">
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-primary-container text-light-primary font-label text-label-sm">
            Complete Holistic Development
          </span>
          <h2 class="font-display text-display-sm md:text-display-md text-light-primary">
            Is Your Child Getting Irritated Easily?
          </h2>
          <p class="font-body text-body-lg text-light-on-surface leading-relaxed">
            Showing stubborn behaviour, frequent mood swings, or difficulty following parents' instructions?
          </p>
          <p class="font-body text-body-lg text-light-on-surface-variant leading-relaxed p-gutter-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
            क्या आपका बच्चा पढ़ाई में Concentrate नहीं कर पाता? जल्दी Distract हो जाता है? एक जगह स्थिर बैठने में परेशानी होती है? <strong class="text-light-primary">Excessive Screen Time</strong> और <strong class="text-light-primary">Mobile Addiction</strong> उसकी Daily Routine को प्रभावित कर रहे हैं?
          </p>
          <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed">
            Then it’s time to transform the way your child learns, thinks, and grows at <strong class="text-light-primary">Medhaversum Gurukulam</strong> — जहाँ खेल-खेल में निखरती है प्रतिभा और सीखने का हर पल बनता है यादगार!
          </p>
          <div class="pt-2 flex flex-wrap gap-3">
            <a href="{{ route('classes') }}" class="inline-flex items-center px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">
              Explore 4-Sunday Schedule →
            </a>
            <a href="{{ route('protocols') }}" class="inline-flex items-center px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-primary-container/40 transition-colors">
              7 Student Protocols
            </a>
          </div>
        </div>

        <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-mono text-mono-sm text-light-secondary uppercase">Fun With Learning</p>
            <h3 class="mt-1 font-title text-title-md text-light-primary">Creative &amp; Engaging Activities</h3>
            <p class="mt-2 font-body text-body-sm text-light-on-surface-variant leading-relaxed">
              यहाँ सीखना सिर्फ पढ़ाई तक सीमित नहीं है — बच्चे खेल-खेल में नई skills सीखते हैं और मुश्किल से मुश्किल tasks को भी आसानी से हल करने का अनुभव प्राप्त करते हैं।
            </p>
          </article>

          <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-mono text-mono-sm text-light-secondary uppercase">Mind &amp; Brain Training</p>
            <h3 class="mt-1 font-title text-title-md text-light-primary">Yoga, ध्यान, योग निद्रा &amp; त्राटक</h3>
            <p class="mt-2 font-body text-body-sm text-light-on-surface-variant leading-relaxed">
              योग, ध्यान (Meditation), योग निद्रा (Yog Nidra), त्राटक (Tratak) और Powerful Brain Training से Focus, Concentration, Memory और मानसिक क्षमताएं निखरती हैं।
            </p>
          </article>

          <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-mono text-mono-sm text-light-secondary uppercase">Signature Attraction</p>
            <h3 class="mt-1 font-title text-title-md text-light-primary">Blindfold Activities</h3>
            <p class="mt-2 font-body text-body-sm text-light-on-surface-variant leading-relaxed">
              बच्चे Blindfold पहनकर <strong>Card Reading, Colour Reading, Book Reading</strong> और <strong>Newspaper Reading</strong> जैसी amazing activities का प्रदर्शन करते हैं।
            </p>
          </article>

          <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-mono text-mono-sm text-light-secondary uppercase">Personality &amp; Stage</p>
            <h3 class="mt-1 font-title text-title-md text-light-primary">Confidence &amp; Self-Control</h3>
            <p class="mt-2 font-body text-body-sm text-light-on-surface-variant leading-relaxed">
              Communication Skills, Confidence, Self-Control और Stage Fear दूर करने पर विशेष ध्यान — हर Activity एक नया Experience, हर Learning एक नई Achievement!
            </p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- Programs Section -->
  <section id="programs" class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
    <div class="flex flex-wrap items-end justify-between gap-gutter-lg mb-gutter-xl">
      <div class="max-w-prose flex flex-col gap-gutter-sm">
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Cognitive Training &amp; Developmental Programs</h2>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Tailored tracks for school-age learners building memory and reading speed, alongside early pediatric developmental support.</p>
      </div>

      <!-- Filter Tabs -->
      <div role="tablist" aria-label="Filter programs" class="inline-flex flex-wrap items-center gap-gutter-xs p-1 rounded-full bg-light-surface-container border border-light-outline-variant">
        <button type="button" role="tab" aria-selected="true" data-filter="all" class="program-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change">
          <span>All Programs</span>
        </button>
        <button type="button" role="tab" aria-selected="false" data-filter="cognitive" class="program-tab px-gutter-md py-2 rounded-full font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change ease-state-change">
          <span>Cognitive Training</span>
        </button>
        <button type="button" role="tab" aria-selected="false" data-filter="development" class="program-tab px-gutter-md py-2 rounded-full font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change ease-state-change">
          <span>Child Development</span>
        </button>
      </div>
    </div>

    <div id="program-grid" class="reveal grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h3 class="font-title text-title-lg text-light-on-surface">Midbrain Activation</h3>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 5–14 yrs · Cognitive Training</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">neurology</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Montessori- and Shichida-inspired sensory exercises that harmonize left- and right-brain activity for calmer focus and sharper intuition.
          </p>
          <ul class="flex flex-col gap-1 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Guided breathwork &amp; emotional settling</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Small batch (4–6 kids) · 12-week cycle</li>
          </ul>
        </div>
        <div class="pt-gutter-xs">
          <a href="#book" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h3 class="font-title text-title-lg text-light-on-surface">Photographic Memory</h3>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 6–16 yrs · Cognitive Training</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">visibility</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Visual-spatial recall and mnemonic frameworks that help students remember diagrams, dates, and concepts effortlessly without rote cramming.
          </p>
          <ul class="flex flex-col gap-1 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Visual-peg &amp; mind-mapping frameworks</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Faster recall for science &amp; board exams</li>
          </ul>
        </div>
        <div class="pt-gutter-xs">
          <a href="#book" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h3 class="font-title text-title-lg text-light-on-surface">Quantum Speed Reading</h3>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 7–16 yrs · Cognitive Training</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">menu_book</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Guided eye-tracking and comprehension drills that build reading fluency, reduce study fatigue, and improve classroom attention.
          </p>
          <ul class="flex flex-col gap-1 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Smooth visual tracking &amp; peripheral span</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Active comprehension without fatigue</li>
          </ul>
        </div>
        <div class="pt-gutter-xs">
          <a href="#book" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h3 class="font-title text-title-lg text-light-on-surface">Neuro-Linguistic &amp; Mindset Coaching</h3>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 8–18 yrs · Cognitive Training</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">psychology</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Practical NLP habits and confidence routines that help young learners overcome exam anxiety, stage hesitation, and distraction.
          </p>
          <ul class="flex flex-col gap-1 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Exam-day calm &amp; stage confidence</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Screen-balance &amp; self-discipline habits</li>
          </ul>
        </div>
        <div class="pt-gutter-xs">
          <a href="#book" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <article data-category="development" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h3 class="font-title text-title-lg text-light-on-surface">Early Child Development &amp; Motor Care</h3>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 2–12 yrs · Child Development</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">child_care</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Individualized pediatric evaluation and motor-coordination guidance led by Dr. Mahesh Sahu to support posture, balance, and school readiness.
          </p>
          <ul class="flex flex-col gap-1 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">check_circle</span> Gross &amp; fine motor milestone support</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">check_circle</span> Dedicated 1-on-1 clinical sessions</li>
          </ul>
        </div>
        <footer>
          <a href="#book" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Schedule clinical evaluation</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </footer>
      </article>

      <article data-category="development" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h3 class="font-title text-title-lg text-light-on-surface">Sensory &amp; Milestone Support</h3>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 2–15 yrs · Child Development</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">diversity_1</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Compassionate, structured neuro-developmental therapy and parent coaching for children with sensory, attention, or developmental delays.
          </p>
          <ul class="flex flex-col gap-1 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">check_circle</span> Calm sensory integration &amp; regulation</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">check_circle</span> Guided home routines for parents</li>
          </ul>
        </div>
        <footer>
          <a href="#book" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Schedule clinical evaluation</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </footer>
      </article>

      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h3 class="font-title text-title-lg text-light-on-surface">Vedic Maths, Blindfold Chess &amp; Seven Chakras</h3>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">6 &amp; 12-Month Courses · Online + Sunday Offline</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">calculate</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Advanced brain optimization blending rapid Vedic Maths tricks, Blindfold Chess &amp; Recognition, Seven Chakras balance, intuition power, and certification.
          </p>
          <ul class="flex flex-col gap-1 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> Online: Mon, Wed, Thu, Fri (5:00–6:30 PM) + Sunday Offline (2.5 hrs)</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-secondary" aria-hidden="true">check_circle</span> 12-Month Course includes 35–40 Days Summer Camp FREE</li>
          </ul>
        </div>
        <div class="pt-gutter-xs">
          <a href="{{ route('plans') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>View 3 / 6 / 12-month offer fees</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <article data-category="development" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h3 class="font-title text-title-lg text-light-on-surface">DMIT (Multiple Intelligence Test)</h3>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Scientific Brain Analysis · Offer ₹6,000</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">fingerprint</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Dermatoglyphics assessment mapping left/right brain performance, multiple intelligences, learning style, IQ/creativity, and career direction.
          </p>
          <ul class="flex flex-col gap-1 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">check_circle</span> Thumb Prints → Detailed Report (3–4 Days) → Expert Counselling</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">check_circle</span> Offer Fee ₹6,000 (Original ₹8,000)</li>
          </ul>
        </div>
        <footer>
          <a href="#book" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Book DMIT assessment</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </footer>
      </article>
    </div>

    <!-- Batch, Schedule & Offer Fee Snapshot Strip -->
    <div class="reveal mt-gutter-xl p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-lg">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
        <div class="p-gutter-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-1">
          <div class="flex items-center gap-2 text-light-secondary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_clock</span>
            <p class="font-mono text-mono-sm">Online + Sunday Mega Class</p>
          </div>
          <p class="font-title text-title-md text-light-on-surface">Mon, Wed, Thu &amp; Fri · 5:00 – 6:30 PM</p>
          <p class="font-body text-body-md text-light-on-surface-variant">Plus Sunday Offline Mega Class (2.5 hrs)</p>
        </div>

        <div class="p-gutter-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-1">
          <div class="flex items-center gap-2 text-light-secondary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">payments</span>
            <p class="font-mono text-mono-sm">Brain Optimization Offer Fees</p>
          </div>
          <p class="font-title text-title-md text-light-on-surface tabular-nums">3M: ₹15,000 · 6M: ₹33,000 · 12M: ₹70,000</p>
          <p class="font-body text-body-md text-light-on-surface-variant">12-Month Track includes 35–40 Days Summer Camp FREE</p>
        </div>

        <div class="p-gutter-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-1">
          <div class="flex items-center gap-2 text-light-secondary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">fingerprint</span>
            <p class="font-mono text-mono-sm">DMIT Brain Profile</p>
          </div>
          <p class="font-title text-title-md text-light-on-surface tabular-nums">Offer ₹6,000 <span class="font-mono text-mono-sm text-light-on-surface-variant line-through">₹8,000</span></p>
          <p class="font-body text-body-md text-light-on-surface-variant">Thumb Prints → Report in 3–4 Days → Counselling</p>
        </div>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
        <p class="font-body text-body-md text-light-on-surface-variant">Explore our hybrid weekday online + Sunday offline class schedule or view complete course pricing.</p>
        <div class="flex flex-wrap gap-gutter-sm">
          <a href="{{ route('classes') }}" class="inline-flex items-center gap-1 px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-lg text-light-primary hover:bg-light-primary-container transition-colors">
            <span>Online &amp; Offline Classes</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="inline-flex items-center gap-1 px-gutter-md py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-90 transition-opacity">
            <span>Courses &amp; Offer Fees</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Meet Dr. Mahesh Sahu -->
  <section id="specialist" class="bg-light-surface-container-low border-y border-light-outline-variant py-section-sm md:py-section">
    <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
      <div class="lg:col-span-4">
        <img src="{{ asset('images/dr-mahesh-sahu.png') }}" alt="Dr. Mahesh Sahu, Founder and Lead Child Development Specialist at Medhaversum Gurukulam" class="w-full max-w-sm mx-auto lg:max-w-none aspect-[3/4] object-cover object-top rounded-lg border border-light-outline-variant bg-light-surface-container-lowest">
      </div>

      <div class="lg:col-span-8 flex flex-col gap-gutter-md">
        <span class="font-label text-label-lg text-light-secondary">Founder &amp; Lead Specialist</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Guided by Dr. Mahesh Sahu (PT)</h2>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
          With over 20 years of clinical practice in Indore, Dr. Mahesh Sahu brings together pediatric physiotherapy, neuro-sensory rehabilitation, and structured gurukulam brain training under one roof in Khatiwala Tank.
        </p>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
          Every child begins with a calm, unhurried baseline observation so parents understand their child's unique learning style, attention rhythm, and motor strengths before joining a batch.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-sm">
          <div class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-headline text-headline-md text-light-primary tabular-nums">20+ yrs</p>
            <p class="font-label text-label-sm text-light-on-surface-variant mt-gutter-xs">Clinical &amp; pediatric experience</p>
          </div>
          <div class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-headline text-headline-md text-light-primary tabular-nums">4.9 / 5</p>
            <p class="font-label text-label-sm text-light-on-surface-variant mt-gutter-xs">Trusted by Indore families</p>
          </div>
          <div class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <p class="font-headline text-headline-md text-light-primary tabular-nums">Ages 2–16</p>
            <p class="font-label text-label-sm text-light-on-surface-variant mt-gutter-xs">Early care to teen memory</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works (3-Step Parent Journey) -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
    <div class="max-w-prose mb-gutter-xl flex flex-col gap-gutter-sm">
      <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">How Your Child's Journey Begins</h2>
      <p class="font-body text-body-md text-light-on-surface-variant text-pretty">A calm, structured three-step onboarding process so parents see clear progress without guesswork.</p>
    </div>

    <div class="reveal grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
      <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event_available</span>
        </div>
        <h3 class="font-title text-title-lg text-light-on-surface">Baseline Observation</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">A 30-minute one-on-one session with Dr. Mahesh Sahu to observe attention span, memory style, and motor coordination.</p>
      </article>

      <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">tune</span>
        </div>
        <h3 class="font-title text-title-lg text-light-on-surface">Personalized Track</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">Small-batch cognitive training or individualized pediatric developmental sessions matched to your child's age and pace.</p>
      </article>

      <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">insights</span>
        </div>
        <h3 class="font-title text-title-lg text-light-on-surface">Parent Progress Reviews</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">Bi-weekly parent check-ins with practical home mindfulness and focus habits to reinforce classroom gains.</p>
      </article>
    </div>

    <!-- Batch & Program Summary Strip -->
    <div class="reveal mt-gutter-xl p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
      <div class="flex flex-wrap items-center gap-gutter-lg">
        <div>
          <p class="font-mono text-mono-sm text-light-secondary">Batch Size</p>
          <p class="font-title text-title-md text-light-on-surface">4–6 Kids (Cognitive) · 1-on-1 (Clinical)</p>
        </div>
        <div>
          <p class="font-mono text-mono-sm text-light-secondary">Foundation Cycle</p>
          <p class="font-title text-title-md text-light-on-surface">12 Weeks · Results in 4–6 Weeks</p>
        </div>
        <div>
          <p class="font-mono text-mono-sm text-light-secondary">Timings</p>
          <p class="font-title text-title-md text-light-on-surface">Mon–Sat · 09:00 AM – 08:00 PM</p>
        </div>
      </div>
      <div class="flex flex-wrap gap-gutter-sm">
        <a href="{{ route('programs') }}" class="inline-flex items-center gap-1 px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-lg text-light-primary hover:bg-light-primary-container transition-colors">
          <span>Full Curriculum</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
        <a href="{{ route('plans') }}" class="inline-flex items-center gap-1 px-gutter-md py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-90 transition-opacity">
          <span>Plans &amp; Batches</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Video Showcase Section -->
  <section id="videos" class="bg-light-surface-container-low border-y border-light-outline-variant py-section-sm md:py-section">
    <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl">
      <div class="flex flex-wrap items-end justify-between gap-gutter-lg mb-gutter-xl">
        <div class="max-w-prose flex flex-col gap-gutter-sm">
          <span class="font-label text-label-lg text-light-secondary">Inside Medhaversum Gurukulam</span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">See Our Sessions &amp; Parent Stories</h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Watch how calm sensory training and guided memory drills look in practice at our Khatiwala Tank center.</p>
        </div>
        <a href="{{ route('about') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
          <span>Read our full story</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <div class="reveal grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
        <article class="hover-card flex flex-col rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant">
          <button type="button" data-video-title="Midbrain Activation &amp; Calm Focus Session" data-video-desc="Watch children practice tactile recognition, breathwork, and bilateral brain exercises in a calm, small-group environment at Khatiwala Tank." class="video-trigger group relative block w-full text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary">
            <img src="{{ asset('images/video-midbrain.png') }}" alt="Midbrain activation session preview" class="w-full aspect-video object-cover">
            <div class="absolute inset-0 bg-light-primary/30 flex items-center justify-center transition-opacity duration-state-change group-hover:bg-light-primary/40">
              <span class="w-14 h-14 rounded-full bg-light-surface-container-lowest text-light-primary flex items-center justify-center shadow-md">
                <span class="material-symbols-outlined text-[30px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">play_arrow</span>
              </span>
            </div>
            <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-light-primary text-light-on-primary font-mono text-mono-sm tabular-nums">03:45</span>
          </button>
          <div class="p-gutter-lg flex flex-col gap-gutter-xs">
            <h3 class="font-title text-title-lg text-light-on-surface">Midbrain Activation &amp; Focus in Action</h3>
            <p class="font-body text-body-md text-light-on-surface-variant">How guided sensory games help 5–14 year olds settle restlessness and sharpen recall.</p>
          </div>
        </article>

        <article class="hover-card flex flex-col rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant">
          <button type="button" data-video-title="Parent Story: Aarav's Confidence Journey" data-video-desc="Aarav's mother shares how six weeks of photographic memory and reading fluency coaching transformed his schoolwork and exam calm." class="video-trigger group relative block w-full text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary">
            <img src="{{ asset('images/video-parent-story.png') }}" alt="Parent and child testimonial video preview" class="w-full aspect-video object-cover">
            <div class="absolute inset-0 bg-light-primary/30 flex items-center justify-center transition-opacity duration-state-change group-hover:bg-light-primary/40">
              <span class="w-14 h-14 rounded-full bg-light-surface-container-lowest text-light-primary flex items-center justify-center shadow-md">
                <span class="material-symbols-outlined text-[30px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">play_arrow</span>
              </span>
            </div>
            <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-light-primary text-light-on-primary font-mono text-mono-sm tabular-nums">02:20</span>
          </button>
          <div class="p-gutter-lg flex flex-col gap-gutter-xs">
            <h3 class="font-title text-title-lg text-light-on-surface">Parent Voices from Indore</h3>
            <p class="font-body text-body-md text-light-on-surface-variant">Hear directly from families on reading confidence, attention span, and Dr. Mahesh Sahu's care.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Parent Testimonials & Quick FAQs Teaser -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-gutter-lg">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <div class="lg:col-span-6 flex flex-col gap-gutter-md">
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Trusted by Indore Parents</h2>
        <blockquote class="p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
          <p class="font-body text-body-md text-light-on-surface text-pretty">"My daughter struggled to sit through 20 minutes of homework. After two months of Midbrain and Memory sessions, she enjoys reading and recalls science diagrams with ease."</p>
          <footer class="font-label text-label-sm text-light-secondary">Neha Joshi · Parent of Class 5 student, Khatiwala Tank</footer>
        </blockquote>
        <blockquote class="p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
          <p class="font-body text-body-md text-light-on-surface text-pretty">"Dr. Mahesh Sahu explains every milestone patiently without rushing. His combination of motor care and calm cognitive guidance gave our son real confidence."</p>
          <footer class="font-label text-label-sm text-light-secondary">Rajesh &amp; Pooja Tiwari · Sapna Sangeeta Road, Indore</footer>
        </blockquote>
      </div>

      <div class="lg:col-span-6 flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-md">
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Common Questions</h2>
          <a href="{{ route('faqs') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline shrink-0">
            <span>All FAQs</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="flex flex-col gap-gutter-sm">
          <details class="p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant" open>
            <summary class="font-title text-title-md text-light-on-surface cursor-pointer list-none flex items-center justify-between gap-gutter-sm">
              <span>What age group is ideal for cognitive training?</span>
              <span class="material-symbols-outlined text-[20px] text-light-secondary shrink-0" aria-hidden="true">expand_more</span>
            </summary>
            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">Midbrain Activation and Memory programs are tailored for ages 5–16, while early developmental and motor care supports children from age 2 onward.</p>
          </details>

          <details class="p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant">
            <summary class="font-title text-title-md text-light-on-surface cursor-pointer list-none flex items-center justify-between gap-gutter-sm">
              <span>Is the initial assessment really free?</span>
              <span class="material-symbols-outlined text-[20px] text-light-secondary shrink-0" aria-hidden="true">expand_more</span>
            </summary>
            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">Yes. Your first 30-minute consultation and baseline observation at our Khatiwala Tank center carries no fee or obligation.</p>
          </details>

          <details class="p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant">
            <summary class="font-title text-title-md text-light-on-surface cursor-pointer list-none flex items-center justify-between gap-gutter-sm">
              <span>How are sessions scheduled around school hours?</span>
              <span class="material-symbols-outlined text-[20px] text-light-secondary shrink-0" aria-hidden="true">expand_more</span>
            </summary>
            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">We run afternoon, evening, and Saturday batches between 09:00 AM and 08:00 PM so children never miss regular school.</p>
          </details>
        </div>
      </div>
    </div>
  </section>

  <!-- Photo Gallery Section -->
  <section id="gallery" class="bg-light-surface-container-low border-y border-light-outline-variant">
    <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-8">
        <div>
          <p class="font-label text-label-md text-light-secondary uppercase tracking-wider">Gurukulam Moments</p>
          <h2 class="mt-2 font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Photo Gallery</h2>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant max-w-2xl">
            Moments from Sunday Offline Mega Classes, Blindfold Reading, Yoga &amp; Meditation, and Summer Camp activities.
          </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
          <a href="{{ route('gallery') }}?upload=1" class="inline-flex items-center gap-2 px-gutter-md py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-secondary transition-colors">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_a_photo</span>
            <span>Add Photo</span>
          </a>
          <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label text-label-md hover:bg-light-primary-container/40 transition-colors">
            <span>View Full Gallery →</span>
          </a>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        @foreach(array_slice($galleryPhotos ?? [], 0, 4) as $photo)
          <a href="{{ route('gallery') }}" class="hover-card group rounded-xl overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant flex flex-col">
            <div class="relative aspect-[4/3] overflow-hidden bg-light-surface-container">
              <img src="{{ $photo['url'] }}" alt="{{ $photo['title'] }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
              <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-light-primary/90 text-light-on-primary font-label text-label-sm">
                {{ $photo['category'] }}
              </span>
            </div>
            <div class="p-gutter-md">
              <h3 class="font-title text-title-sm text-light-primary line-clamp-1">{{ $photo['title'] }}</h3>
              @if(!empty($photo['caption']))
                <p class="mt-1 font-body text-body-sm text-light-on-surface-variant line-clamp-2">{{ $photo['caption'] }}</p>
              @endif
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Latest Blogs Section -->
  <section id="blogs" class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section border-b border-light-outline-variant">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-8">
      <div>
        <p class="font-label text-label-md text-light-secondary uppercase tracking-wider">Parenting &amp; Brain Science</p>
        <h2 class="mt-2 font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Latest Blogs &amp; Guides</h2>
        <p class="mt-2 font-body text-body-md text-light-on-surface-variant max-w-2xl">
          Insights from Dr. Mahesh Sahu (PT) on reducing screen time, Blindfold Activities, Yoga Nidra, and building calm focus.
        </p>
      </div>
      <div class="flex flex-wrap gap-3 shrink-0">
        <a href="{{ route('blogs') }}?write=1" class="inline-flex items-center gap-2 px-gutter-md py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-secondary transition-colors">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit_note</span>
          <span>Write Blog</span>
        </a>
        <a href="{{ route('blogs') }}" class="inline-flex items-center gap-2 px-gutter-md py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-primary font-label text-label-md hover:bg-light-primary-container/40 transition-colors">
          <span>View All Blogs →</span>
        </a>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
      @foreach(array_slice($blogPosts ?? [], 0, 3) as $post)
        <article class="hover-card rounded-xl overflow-hidden bg-light-surface-container-low border border-light-outline-variant flex flex-col">
          <a href="{{ route('blogs.show', $post['slug']) }}" class="block aspect-[16/10] overflow-hidden bg-light-surface-container">
            <img src="{{ $post['image_url'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
          </a>
          <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-3">
            <div>
              <div class="flex items-center justify-between gap-2 font-mono text-mono-sm text-light-secondary">
                <span>{{ $post['category'] }}</span>
                <span>{{ $post['date'] }}</span>
              </div>
              <h3 class="mt-2 font-title text-title-md text-light-primary leading-snug">
                <a href="{{ route('blogs.show', $post['slug']) }}" class="hover:underline">{{ $post['title'] }}</a>
              </h3>
              <p class="mt-1.5 font-body text-body-sm text-light-on-surface-variant line-clamp-3">{{ $post['excerpt'] }}</p>
            </div>
            <a href="{{ route('blogs.show', $post['slug']) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">
              Read Article →
            </a>
          </div>
        </article>
      @endforeach
    </div>
  </section>

  <!-- Visit & Book Assessment -->
  <section id="book" class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
    <div id="visit" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Visit Khatiwala Tank Center</h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Walk in for a parent consultation or book a 30-minute baseline cognitive and developmental assessment for your child.
          </p>
        </div>

        <div class="flex flex-col gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
          <div class="flex items-start gap-gutter-md">
            <span class="material-symbols-outlined text-[22px] text-light-secondary shrink-0 mt-0.5" aria-hidden="true">location_on</span>
            <div>
              <p class="font-title text-title-md text-light-on-surface">Medhaversum Gurukulam (Talent Gurukul)</p>
              <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">584-C / 562 Khatiwala Tank, Near Brilliant School, Indore, Madhya Pradesh 452001</p>
            </div>
          </div>

          <div class="flex items-start gap-gutter-md">
            <span class="material-symbols-outlined text-[22px] text-light-secondary shrink-0 mt-0.5" aria-hidden="true">schedule</span>
            <div>
              <p class="font-title text-title-md text-light-on-surface">Center Timings</p>
              <p class="font-mono text-mono-sm text-light-on-surface-variant mt-gutter-xs tabular-nums">Mon – Sat · 09:00 AM – 08:00 PM</p>
            </div>
          </div>

          <div class="flex items-start gap-gutter-md">
            <span class="material-symbols-outlined text-[22px] text-light-secondary shrink-0 mt-0.5" aria-hidden="true">call</span>
            <div>
              <p class="font-title text-title-md text-light-on-surface">Direct Helpline</p>
              <p class="font-mono text-mono-sm text-light-on-surface-variant mt-gutter-xs tabular-nums">+91 98933 62477</p>
            </div>
          </div>

          <div class="pt-gutter-xs">
            <a href="tel:+919893362477" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>
              <span>Call Khatiwala Tank Center</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Assessment Booking Form -->
      <div class="lg:col-span-7 p-gutter-lg md:p-gutter-xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <h3 class="font-headline text-headline-md text-light-primary mb-gutter-xs">Book a Free Child Assessment</h3>
        <p class="font-body text-body-md text-light-on-surface-variant mb-gutter-lg">Share your details below and Dr. Mahesh Sahu's team will confirm a convenient slot.</p>

        @if(session('assessment_success'))
          <div id="form-success" class="mb-gutter-lg p-gutter-md rounded-md bg-light-primary-container text-light-on-primary-container flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
            <p class="font-body text-body-md">{{ session('assessment_success') }}</p>
          </div>
        @endif

        @if($errors->any())
          <div class="mb-gutter-lg p-gutter-md rounded-md bg-error/10 border border-error text-error flex flex-col gap-gutter-xs">
            <p class="font-label text-label-lg">Please check the form fields:</p>
            <ul class="list-disc pl-5 font-body text-body-md">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form id="assessment-form" method="POST" action="{{ route('assessments.store') }}#book" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          @csrf
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Parent full name</span>
            <input type="text" name="parent_name" value="{{ old('parent_name') }}" required placeholder="e.g. Anjali Verma" class="w-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </label>

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Child's age (years)</span>
            <input type="number" name="child_age" value="{{ old('child_age') }}" min="2" max="18" required placeholder="e.g. 8" class="w-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </label>

          <label class="flex flex-col gap-gutter-xs sm:col-span-2">
            <span class="font-label text-label-lg text-light-on-surface">Phone or WhatsApp number</span>
            <div class="relative flex items-center">
              <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 pointer-events-none">call</span>
              <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+91 98933 62477" inputmode="tel" class="w-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant pl-11 pr-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>
          </label>

          <label class="flex flex-col gap-gutter-xs sm:col-span-2">
            <span class="font-label text-label-lg text-light-on-surface">Primary area of interest</span>
            <select name="program" class="w-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              @php
                $programs = [
                  'Brain Optimization — 3 Months Course (Offer ₹15,000)',
                  'Brain Optimization — 6 Months Course (Offer ₹33,000)',
                  'Brain Optimization — 12 Months + Free Summer Camp (Offer ₹70,000)',
                  'DMIT Assessment — Brain & Personality Analysis (Offer ₹6,000)',
                  'Midbrain Activation & Focus (Ages 5–14)',
                  'Photographic Memory & Speed Reading',
                  'Early Child Development & Motor Care (Ages 2–12)',
                  'Sensory & Milestone Support',
                ];
              @endphp
              @foreach($programs as $program)
                <option value="{{ $program }}" @selected(old('program') === $program)>{{ $program }}</option>
              @endforeach
            </select>
          </label>

          <div class="sm:col-span-2 pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-md">
            <span class="font-label text-label-sm text-light-on-surface-variant">Free 30-minute consultation · No obligation</span>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
              <span>Book Free Assessment</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- Video Preview Modal -->
  <div id="video-modal" hidden class="fixed inset-0 z-50 bg-light-on-surface/70 flex items-center justify-center p-gutter-lg" role="dialog" aria-modal="true" aria-labelledby="video-modal-title">
    <div class="w-full max-w-2xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md">
        <div>
          <span class="font-label text-label-sm text-light-secondary">Center Video Preview</span>
          <h3 id="video-modal-title" class="font-headline text-headline-md text-light-primary">Session Preview</h3>
        </div>
        <button id="video-modal-close" type="button" aria-label="Close video preview" class="w-10 h-10 rounded-full bg-light-surface-container-low text-light-on-surface border border-light-outline-variant flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="aspect-video rounded-md bg-light-primary text-light-on-primary flex flex-col items-center justify-center gap-gutter-sm p-gutter-lg text-center">
        <span class="material-symbols-outlined text-[48px] text-light-secondary-container" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">smart_display</span>
        <p id="video-modal-desc" class="font-body text-body-md text-light-primary-container max-w-md">Watch our Khatiwala Tank session highlight.</p>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      const tabs = document.querySelectorAll('.program-tab');
      const cards = document.querySelectorAll('.program-card');

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          const filter = tab.getAttribute('data-filter');
          tabs.forEach(function (t) {
            const active = t === tab;
            t.setAttribute('aria-selected', active ? 'true' : 'false');
            t.classList.toggle('bg-light-primary', active);
            t.classList.toggle('text-light-on-primary', active);
            t.classList.toggle('text-light-on-surface-variant', !active);
          });

          cards.forEach(function (card) {
            const cat = card.getAttribute('data-category');
            const show = filter === 'all' || cat === filter;
            card.hidden = !show;
          });
        });
      });

      const modal = document.getElementById('video-modal');
      const modalTitle = document.getElementById('video-modal-title');
      const modalDesc = document.getElementById('video-modal-desc');
      const modalClose = document.getElementById('video-modal-close');
      document.querySelectorAll('.video-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (!modal) return;
          modalTitle.textContent = btn.getAttribute('data-video-title') || 'Session Preview';
          modalDesc.textContent = btn.getAttribute('data-video-desc') || '';
          modal.hidden = false;
        });
      });
      if (modalClose && modal) {
        modalClose.addEventListener('click', function () { modal.hidden = true; });
        modal.addEventListener('click', function (e) { if (e.target === modal) modal.hidden = true; });
      }
    })();
  </script>
@endpush
