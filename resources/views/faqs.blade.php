@extends('layouts.app')

@section('title', 'FAQs — Medhaversum Gurukulam, Indore')

@section('content')
  <!-- Page Header + Filter Controls -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-gutter-xl">
    <div class="max-w-2xl flex flex-col gap-gutter-sm mb-gutter-xl">
      <span class="font-label text-label-lg text-light-secondary">Parent Guide · Khatiwala Tank, Indore</span>
      <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">Frequently Asked Questions</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">Clear, practical answers about our cognitive training programs, pediatric developmental care, batch sizes, and free assessment process.</p>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-gutter-md mb-gutter-lg">
      <div class="inline-flex flex-wrap gap-gutter-xs p-1 rounded-full bg-light-surface-container border border-light-outline-variant" role="tablist" aria-label="FAQ categories">
        <button type="button" role="tab" aria-selected="true" data-faq-filter="all" class="faq-tab px-gutter-md py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg">All Questions</button>
        <button type="button" role="tab" aria-selected="false" data-faq-filter="cognitive" class="faq-tab px-gutter-md py-2 rounded-full text-light-on-surface-variant font-label text-label-lg">Cognitive Training</button>
        <button type="button" role="tab" aria-selected="false" data-faq-filter="developmental" class="faq-tab px-gutter-md py-2 rounded-full text-light-on-surface-variant font-label text-label-lg">Child Development</button>
        <button type="button" role="tab" aria-selected="false" data-faq-filter="admissions" class="faq-tab px-gutter-md py-2 rounded-full text-light-on-surface-variant font-label text-label-lg">Admissions &amp; Timings</button>
      </div>

      <div class="w-full sm:w-80">
        <label for="faq-search" class="sr-only">Search FAQs</label>
        <input id="faq-search" type="search" placeholder="Search topic (e.g. age, midbrain, timings)..." class="w-full px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-0">
      </div>
    </div>

    <!-- FAQ Accordion List -->
    <div id="faq-list" class="flex flex-col gap-gutter-md">
      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="cognitive">
        <button type="button" aria-expanded="true" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Cognitive Training · Ages 5–14 yrs</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">What is Midbrain Activation and how does it help in school?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_less</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg">
          <p class="font-body text-body-md text-light-on-surface-variant">Midbrain Activation uses structured sensory, auditory, and breathing exercises to strengthen communication between the left and right hemispheres of the brain. In daily school life, parents notice calmer emotional regulation, longer study focus, and stronger confidence during exams.</p>
        </div>
      </article>

      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="cognitive">
        <button type="button" aria-expanded="false" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Cognitive Training · Ages 6–16 yrs</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">How do Photographic Memory and Quantum Speed Reading work?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_more</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg" hidden>
          <p class="font-body text-body-md text-light-on-surface-variant">Instead of rote repetition, children learn visual-peg, mind-mapping, and rapid eye-tracking techniques. This allows them to absorb textbook chapters visually and recall key dates, diagrams, and answers with far less exam stress.</p>
        </div>
      </article>

      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="developmental">
        <button type="button" aria-expanded="false" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Child Development · Ages 2–15 yrs</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">What does Dr. Mahesh Sahu evaluate during the Developmental Assessment?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_more</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg" hidden>
          <p class="font-body text-body-md text-light-on-surface-variant">Dr. Mahesh Sahu (PT) conducts a calm, 1-on-1 clinical observation covering gross and fine motor milestones, balance, sensory processing, eye-hand coordination, and attention readiness—then recommends either a cognitive track or individualized motor/sensory care.</p>
        </div>
      </article>

      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="developmental">
        <button type="button" aria-expanded="false" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Child Development · Care Model</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">Are sessions conducted 1-on-1 or in groups?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_more</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg" hidden>
          <p class="font-body text-body-md text-light-on-surface-variant">Cognitive training batches are kept intentionally small (4 to 6 children of similar age) so every learner receives personal attention. Early child development, motor care, and sensory integration sessions are conducted 1-on-1 with Dr. Sahu's team.</p>
        </div>
      </article>

      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="admissions">
        <button type="button" aria-expanded="false" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Admissions &amp; Timings</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">Is the initial assessment really free, and how long does it take?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_more</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg" hidden>
          <p class="font-body text-body-md text-light-on-surface-variant">Yes. The first 30-minute consultation and baseline assessment at our Khatiwala Tank center is complimentary, with no obligation to enroll. Parents receive clear, honest feedback on whether a program fits their child.</p>
        </div>
      </article>

      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="admissions">
        <button type="button" aria-expanded="false" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Admissions &amp; Timings</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">What are the center timings and where are you located?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_more</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg" hidden>
          <p class="font-body text-body-md text-light-on-surface-variant">We are open Monday through Saturday from 09:00 AM to 08:00 PM at 584-C / 562 Khatiwala Tank, Near Brilliant School, Indore, MP 452001. Evening and Saturday batches are available for school-going children.</p>
        </div>
      </article>

      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="cognitive">
        <button type="button" aria-expanded="false" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Cognitive Training · Progress</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">How soon do parents notice changes in focus and memory?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_more</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg" hidden>
          <p class="font-body text-body-md text-light-on-surface-variant">Most families observe steadier homework sitting tolerance and calmer routines within 4 to 6 weeks, with measurable recall and speed-reading gains building over the full 12-week foundation cycle.</p>
        </div>
      </article>

      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="admissions">
        <button type="button" aria-expanded="false" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Admissions &amp; Fees · Hybrid Format</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">What are the Brain Optimization course durations, timings, and offer fees?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_more</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg" hidden>
          <p class="font-body text-body-md text-light-on-surface-variant">We offer 3-Month (Offer ₹15,000; Original ₹18,000), 6-Month (Offer ₹33,000; Original ₹36,000 with Blindfold Chess), and 12-Month (Offer ₹70,000; Original ₹72,000 with Vedic Maths, NLP, Seven Chakras &amp; FREE 35–40 Days Summer Camp) tracks. Regular online classes run Mon, Wed, Thu &amp; Fri from 5:00 PM to 6:30 PM (1.5 hours), plus a 2.5-hour Sunday Offline Mega Class.</p>
        </div>
      </article>

      <article class="faq-item rounded-lg bg-light-surface-container-lowest border border-light-outline-variant" data-faq-category="cognitive">
        <button type="button" aria-expanded="false" class="faq-trigger w-full p-gutter-lg flex items-center justify-between gap-gutter-md text-left">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Assessment · DMIT</span>
            <h2 class="font-title text-title-lg text-light-primary mt-gutter-xs">What is DMIT (Dermatoglyphics Multiple Intelligence Test) and how does it work?</h2>
          </div>
          <span class="faq-icon material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true">expand_more</span>
        </button>
        <div class="faq-panel px-gutter-lg pb-gutter-lg" hidden>
          <p class="font-body text-body-md text-light-on-surface-variant">DMIT is a scientific brain and personality analysis (Offer Fee ₹6,000 vs Original ₹8,000). It works in 3 simple steps: 1. Thumb Prints → 2. Detailed Analysis Report within 3–4 days → 3. Expert Counselling. It reveals left/right brain performance, multiple intelligences, learning style, strengths, emotional profile, IQ/creativity level, and career opportunities.</p>
        </div>
      </article>
    </div>

    <!-- Bottom CTA Banner -->
    <div class="mt-section-sm rounded-xl bg-light-surface-container-low border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-wrap items-center justify-between gap-gutter-lg">
      <div>
        <h2 class="font-headline text-headline-md text-light-primary">Still have a specific question about your child?</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Speak directly with Dr. Mahesh Sahu's team at +91 98933 62477 or book a free 30-minute visit.</p>
      </div>
      <a href="{{ route('home') }}#book" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg">
        <span>Book Free Assessment</span>
      </a>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    (function () {
      let currentCat = 'all';
      let currentQuery = '';
      const tabs = document.querySelectorAll('.faq-tab');
      const items = document.querySelectorAll('.faq-item');
      const search = document.getElementById('faq-search');

      function applyFilter() {
        items.forEach(function (item) {
          const cat = item.getAttribute('data-faq-category');
          const text = item.textContent.toLowerCase();
          const matchCat = currentCat === 'all' || cat === currentCat;
          const matchQuery = !currentQuery || text.includes(currentQuery);
          item.hidden = !(matchCat && matchQuery);
        });
      }

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          currentCat = tab.getAttribute('data-faq-filter');
          tabs.forEach(function (t) {
            const active = t === tab;
            t.setAttribute('aria-selected', active ? 'true' : 'false');
            t.classList.toggle('bg-light-primary', active);
            t.classList.toggle('text-light-on-primary', active);
            t.classList.toggle('text-light-on-surface-variant', !active);
          });
          applyFilter();
        });
      });

      if (search) {
        search.addEventListener('input', function () {
          currentQuery = search.value.trim().toLowerCase();
          applyFilter();
        });
      }

      document.querySelectorAll('.faq-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const expanded = btn.getAttribute('aria-expanded') === 'true';
          const panel = btn.nextElementSibling;
          const icon = btn.querySelector('.faq-icon');
          btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
          if (panel) panel.hidden = expanded;
          if (icon) icon.textContent = expanded ? 'expand_more' : 'expand_less';
        });
      });
    })();
  </script>
@endpush
