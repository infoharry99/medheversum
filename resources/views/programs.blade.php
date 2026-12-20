@extends('layouts.app')

@section('title', 'Programs & Curriculum — Medhaversum Gurukulam, Indore')

@section('content')
  <!-- Page Header -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-gutter-xl">
    <div class="flex flex-wrap items-end justify-between gap-gutter-lg mb-gutter-xl">
      <div class="max-w-2xl flex flex-col gap-gutter-sm animate-hero">
        <span class="font-label text-label-lg text-light-secondary">Curriculum · Ages 2 to 18 Years</span>
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">Cognitive Training &amp; Developmental Programs</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">Age-matched tracks designed to build calm focus, photographic recall, reading fluency, and pediatric motor confidence at our Khatiwala Tank center.</p>
      </div>

      <!-- Filter Tabs -->
      <div role="tablist" aria-label="Filter programs" class="inline-flex flex-wrap items-center gap-gutter-xs p-1 rounded-full bg-light-surface-container border border-light-outline-variant">
        <button type="button" role="tab" aria-selected="true" data-filter="all" class="program-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change">
          <span>All Programs (8)</span>
        </button>
        <button type="button" role="tab" aria-selected="false" data-filter="cognitive" class="program-tab px-gutter-md py-2 rounded-full font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change ease-state-change">
          <span>Cognitive Training</span>
        </button>
        <button type="button" role="tab" aria-selected="false" data-filter="development" class="program-tab px-gutter-md py-2 rounded-full font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change ease-state-change">
          <span>Child Development</span>
        </button>
      </div>
    </div>

    <!-- Programs Grid -->
    <div id="program-grid" class="reveal grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Midbrain Activation</h2>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 5–14 yrs · Small Batch (4–6 kids)</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">neurology</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Montessori- and Shichida-inspired sensory exercises that harmonize left- and right-brain activity for calmer focus and sharper intuition.
          </p>
          <ul class="flex flex-col gap-1.5 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Guided breathwork &amp; emotional settling</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Tactile &amp; auditory sensory games</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Improved homework sitting tolerance</li>
          </ul>
        </div>
        <div class="pt-gutter-xs flex items-center justify-between gap-gutter-md border-t border-light-outline-variant">
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-secondary hover:underline">View batch plan</a>
        </div>
      </article>

      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Photographic Memory</h2>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 6–16 yrs · Small Batch (4–6 kids)</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">visibility</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Visual-spatial recall and mnemonic frameworks that help students remember diagrams, dates, and concepts effortlessly without rote cramming.
          </p>
          <ul class="flex flex-col gap-1.5 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Visual-peg &amp; memory palace techniques</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Structured mind-mapping for school subjects</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Faster recall of science &amp; history facts</li>
          </ul>
        </div>
        <div class="pt-gutter-xs flex items-center justify-between gap-gutter-md border-t border-light-outline-variant">
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-secondary hover:underline">View batch plan</a>
        </div>
      </article>

      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Quantum Speed Reading</h2>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 7–16 yrs · Small Batch (4–6 kids)</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">menu_book</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Guided eye-tracking and comprehension drills that build reading fluency, reduce study fatigue, and improve classroom attention.
          </p>
          <ul class="flex flex-col gap-1.5 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Smooth visual tracking &amp; peripheral span</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Active comprehension &amp; keyword scanning</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Reduced sub-vocalization &amp; reading fatigue</li>
          </ul>
        </div>
        <div class="pt-gutter-xs flex items-center justify-between gap-gutter-md border-t border-light-outline-variant">
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-secondary hover:underline">View batch plan</a>
        </div>
      </article>

      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Neuro-Linguistic &amp; Mindset Coaching</h2>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 8–18 yrs · Small Batch (4–6 kids)</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">psychology</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Practical NLP habits and confidence routines that help young learners overcome exam anxiety, stage hesitation, and distraction.
          </p>
          <ul class="flex flex-col gap-1.5 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Calm exam-day &amp; stage-confidence anchoring</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Positive self-talk &amp; goal-setting habits</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Screen-balance &amp; self-discipline routines</li>
          </ul>
        </div>
        <div class="pt-gutter-xs flex items-center justify-between gap-gutter-md border-t border-light-outline-variant">
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-secondary hover:underline">View batch plan</a>
        </div>
      </article>

      <article data-category="development" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Early Child Development &amp; Motor Care</h2>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 2–12 yrs · 1-on-1 Clinical Care</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">child_care</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Individualized pediatric evaluation and motor-coordination guidance led by Dr. Mahesh Sahu to support posture, balance, and school readiness.
          </p>
          <ul class="flex flex-col gap-1.5 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Gross &amp; fine motor milestone support</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Posture, gait &amp; balance strengthening</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Eye-hand coordination for handwriting</li>
          </ul>
        </div>
        <footer class="pt-gutter-xs flex items-center justify-between gap-gutter-md border-t border-light-outline-variant">
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Schedule clinical evaluation</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-secondary hover:underline">View 1-on-1 plan</a>
        </footer>
      </article>

      <article data-category="development" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Sensory &amp; Milestone Support</h2>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Ages 2–15 yrs · 1-on-1 Clinical Care</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">diversity_1</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Compassionate, structured neuro-developmental therapy and parent coaching for children with sensory, attention, or developmental delays.
          </p>
          <ul class="flex flex-col gap-1.5 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Calm sensory integration activities</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Attention &amp; regulation scaffolding</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Guided home routines for parents</li>
          </ul>
        </div>
        <footer class="pt-gutter-xs flex items-center justify-between gap-gutter-md border-t border-light-outline-variant">
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Schedule clinical evaluation</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-secondary hover:underline">View 1-on-1 plan</a>
        </footer>
      </article>

      <article data-category="cognitive" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">Vedic Maths, Blindfold Chess &amp; Seven Chakras</h2>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">6 &amp; 12-Month Brain Optimization · Online + Sunday Offline</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-secondary shrink-0" aria-hidden="true">calculate</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Advanced right-brain and analytical mastery combining rapid Vedic Maths tricks, Blindfold Chess &amp; Recognition, Seven Chakras balance, and intuition power.
          </p>
          <ul class="flex flex-col gap-1.5 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Regular Online: Mon, Wed, Thu &amp; Fri (5:00 – 6:30 PM)</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> Sunday Offline Mega Class (2.5 hrs) + Certification</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">check_circle</span> 12-Month Track includes 35–40 Days Summer Camp FREE</li>
          </ul>
        </div>
        <div class="pt-gutter-xs flex items-center justify-between gap-gutter-md border-t border-light-outline-variant">
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Request demo session</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-secondary hover:underline">View course fees</a>
        </div>
      </article>

      <article data-category="development" class="program-card hover-card flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-start justify-between gap-gutter-md">
            <div>
              <h2 class="font-title text-title-lg text-light-on-surface">DMIT (Multiple Intelligence Test)</h2>
              <p class="font-mono text-mono-sm text-light-secondary mt-gutter-xs tabular-nums">Scientific Brain &amp; Personality Analysis · Offer ₹6,000</p>
            </div>
            <span class="material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">fingerprint</span>
          </header>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Dermatoglyphics Multiple Intelligence Test analyzing left/right brain performance, multiple intelligences, learning style, IQ/creativity, and career opportunities.
          </p>
          <ul class="flex flex-col gap-1.5 pt-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Step 1: Simple, painless Thumb Prints scan</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Step 2: Detailed Analysis Report within 3–4 days</li>
            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">check_circle</span> Step 3: 1-on-1 Expert Counselling (Original ₹8,000 → ₹6,000)</li>
          </ul>
        </div>
        <footer class="pt-gutter-xs flex items-center justify-between gap-gutter-md border-t border-light-outline-variant">
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
            <span>Book DMIT assessment</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('plans') }}" class="font-label text-label-sm text-light-secondary hover:underline">See DMIT details</a>
        </footer>
      </article>
    </div>

    <!-- Bottom CTA -->
    <div class="mt-section-sm rounded-xl bg-light-surface-container-low border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-wrap items-center justify-between gap-gutter-lg">
      <div>
        <h2 class="font-headline text-headline-md text-light-primary">Not sure which program fits your child?</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Start with a complimentary 30-minute baseline observation with Dr. Mahesh Sahu (PT).</p>
      </div>
      <div class="flex flex-wrap gap-gutter-md">
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg">
          <span>Book Free Assessment</span>
        </a>
        <a href="{{ route('plans') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg">
          <span>See Plans &amp; Batches</span>
        </a>
      </div>
    </div>
  </section>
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
            card.hidden = !(filter === 'all' || cat === filter);
          });
        });
      });
    })();
  </script>
@endpush
