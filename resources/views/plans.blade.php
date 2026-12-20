@extends('layouts.app')

@section('title', 'Plans, Batches & How We Work — Medhaversum Gurukulam, Indore')

@section('content')
  <!-- Page Header -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-section-sm">
    <div class="max-w-2xl flex flex-col gap-gutter-sm animate-hero">
      <span class="font-label text-label-lg text-light-secondary">Transparent Structure · Khatiwala Tank, Indore</span>
      <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">Plans, Batches &amp; How We Work</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">Every child starts with a complimentary 30-minute observation before joining an age-matched small batch or 1-on-1 clinical care track.</p>
    </div>
  </section>

  <!-- 3-Step Parent Journey -->
  <section class="bg-light-surface-container-low border-y border-light-outline-variant py-section-sm md:py-section">
    <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl">
      <div class="max-w-prose mb-gutter-xl flex flex-col gap-gutter-sm">
        <span class="font-label text-label-lg text-light-secondary">Our 3-Step Onboarding Process</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">How Your Child's Journey Begins</h2>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">A calm, structured process so parents see clear progress without guesswork.</p>
      </div>

      <div class="reveal grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
        <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
          <div class="flex items-center justify-between">
            <div class="w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event_available</span>
            </div>
            <span class="font-mono text-mono-sm text-light-secondary">Step 01</span>
          </div>
          <h3 class="font-title text-title-lg text-light-on-surface">Baseline Observation</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">A complimentary 30-minute 1-on-1 session with Dr. Mahesh Sahu (PT) to observe attention span, memory style, sensory comfort, and motor coordination.</p>
        </article>

        <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
          <div class="flex items-center justify-between">
            <div class="w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">tune</span>
            </div>
            <span class="font-mono text-mono-sm text-light-secondary">Step 02</span>
          </div>
          <h3 class="font-title text-title-lg text-light-on-surface">Personalized Track</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">Placement in an age-matched small cognitive batch (4–6 kids) or individualized 1-on-1 pediatric developmental sessions matched to your child's pace.</p>
        </article>

        <article class="hover-card flex flex-col gap-gutter-sm p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
          <div class="flex items-center justify-between">
            <div class="w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">insights</span>
            </div>
            <span class="font-mono text-mono-sm text-light-secondary">Step 03</span>
          </div>
          <h3 class="font-title text-title-lg text-light-on-surface">Parent Progress Reviews</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">Bi-weekly parent check-ins with practical home mindfulness and focus habits to reinforce classroom gains over the 12-week cycle.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- Official Brochure: Brain Optimization Courses & Offer Fees -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
    <div class="max-w-2xl mb-gutter-xl flex flex-col gap-gutter-sm">
      <span class="font-label text-label-lg text-light-secondary">Official Course &amp; Fee Structure · Online + Sunday Offline</span>
      <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Brain Optimization Courses &amp; Offer Fees</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Structured 3, 6, and 12-month hybrid tracks combining live online weekday training with hands-on Sunday offline mega classes.</p>
    </div>

    <!-- Hybrid Schedule Strip -->
    <div class="reveal mb-gutter-xl p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
      <div class="flex items-start gap-gutter-sm">
        <span class="material-symbols-outlined text-[22px] text-light-secondary mt-0.5" aria-hidden="true">laptop_chromebook</span>
        <div>
          <p class="font-mono text-mono-sm text-light-secondary">Regular Online Classes</p>
          <p class="font-title text-title-md text-light-on-surface">Mon, Wed, Thu &amp; Fri · 5:00 – 6:30 PM (1.5 Hrs)</p>
        </div>
      </div>
      <div class="flex items-start gap-gutter-sm">
        <span class="material-symbols-outlined text-[22px] text-light-secondary mt-0.5" aria-hidden="true">groups</span>
        <div>
          <p class="font-mono text-mono-sm text-light-secondary">Sunday Mega Class (Offline)</p>
          <p class="font-title text-title-md text-light-on-surface">2.5 Hours with Children + Practice Activities</p>
        </div>
      </div>
      <div class="flex items-start gap-gutter-sm">
        <span class="material-symbols-outlined text-[22px] text-light-secondary mt-0.5" aria-hidden="true">workspace_premium</span>
        <div>
          <p class="font-mono text-mono-sm text-light-secondary">12-Month Special Bonus</p>
          <p class="font-title text-title-md text-light-on-surface">35–40 Days Summer Camp FREE + Certification</p>
        </div>
      </div>
    </div>

    <div class="reveal grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch mb-gutter-xl">
      <!-- 3 Months Course -->
      <article class="hover-card flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-mono text-mono-sm text-light-secondary">Build Strong Brain Foundation</span>
          <h3 class="font-headline text-headline-md text-light-primary">3 Months Course</h3>
          <div class="flex items-baseline gap-gutter-sm">
            <p class="font-headline text-headline-lg text-light-secondary tabular-nums">₹15,000</p>
            <span class="font-mono text-mono-sm text-light-on-surface-variant line-through tabular-nums">₹18,000</span>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">Core Mid-Brain Activation &amp; study-focus foundation with certificate by expert trainers.</p>
          <ul class="flex flex-col gap-2 pt-gutter-sm font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Mid Brain Activation &amp; smart study techniques</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Better focus, stronger memory &amp; confidence</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Reduced aggression, no stage fear &amp; better communication</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Regular small tasks, practice activities &amp; certificate</li>
          </ul>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-surface-container-low text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-primary-container transition-colors">
          Enroll in 3-Month Course
        </a>
      </article>

      <!-- 6 Months Course -->
      <article class="hover-card flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded-xl bg-light-surface-container-lowest border-2 border-light-secondary">
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-mono text-mono-sm text-light-secondary">Enhance Focus &amp; Performance</span>
          <h3 class="font-headline text-headline-md text-light-primary">6 Months Course</h3>
          <div class="flex items-baseline gap-gutter-sm">
            <p class="font-headline text-headline-lg text-light-secondary tabular-nums">₹33,000</p>
            <span class="font-mono text-mono-sm text-light-on-surface-variant line-through tabular-nums">₹36,000</span>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">Deepens right-brain activation with blindfold cognitive challenges and sustained focus training.</p>
          <ul class="flex flex-col gap-2 pt-gutter-sm font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> All 3-Month Mid Brain Activation &amp; memory modules</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Blindfold Chess &amp; Blindfold Activities</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Mon/Wed/Thu/Fri Online + Sunday Offline Mega Class</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Certificate by Expert Trainers</li>
          </ul>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-90 transition-opacity">
          Enroll in 6-Month Course
        </a>
      </article>

      <!-- 12 Months Course -->
      <article class="hover-card flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded-xl bg-light-primary text-light-on-primary shadow-lg">
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-mono text-mono-sm text-light-secondary-container">Best Value · Free 35–40 Days Summer Camp</span>
          <h3 class="font-headline text-headline-md text-light-on-primary">12 Months Course</h3>
          <div class="flex items-baseline gap-gutter-sm">
            <p class="font-headline text-headline-lg text-light-secondary-container tabular-nums">₹70,000</p>
            <span class="font-mono text-mono-sm text-light-primary-container/80 line-through tabular-nums">₹72,000</span>
          </div>
          <p class="font-body text-body-md text-light-primary-container">Complete brain development with fun activities, NLP, Vedic Maths, Seven Chakras &amp; Free Summer Camp.</p>
          <ul class="flex flex-col gap-2 pt-gutter-sm font-body text-body-md text-light-primary-container">
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check</span> 35–40 Days Summer Camp FREE Included</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check</span> NLP Techniques &amp; Tricks + Vedic Maths Tricks</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check</span> Mid-Brain Activation &amp; Blindfold Recognition</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check</span> Seven Chakras Balance, Intuition Power &amp; Certification</li>
          </ul>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-lg hover:opacity-95 transition-opacity">
          Enroll + Claim Free Summer Camp
        </a>
      </article>
    </div>

    <!-- DMIT Assessment Card -->
    <div class="reveal rounded-xl bg-light-surface-container-low border border-light-outline-variant p-gutter-lg md:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center mb-section-sm">
      <div class="lg:col-span-8 flex flex-col gap-gutter-sm">
        <span class="font-mono text-mono-sm text-light-secondary">DMIT · Scientific Analysis of Your Child's Brain &amp; Personality</span>
        <h3 class="font-headline text-headline-md text-light-primary">Dermatoglyphics Multiple Intelligence Test (DMIT)</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">Understand your child's innate strengths, left/right brain balance, learning style, emotional profile, IQ, creativity, and ideal career opportunities through a simple 3-step process: <strong>1. Thumb Prints → 2. Detailed Report (3–4 Days) → 3. Expert Counselling</strong>.</p>
      </div>
      <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col items-start lg:items-end justify-between gap-gutter-sm">
        <div class="flex items-baseline gap-gutter-sm">
          <span class="font-headline text-headline-lg text-light-secondary tabular-nums">₹6,000</span>
          <span class="font-mono text-mono-sm text-light-on-surface-variant line-through tabular-nums">₹8,000</span>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-90 transition-opacity">
          Book DMIT Assessment
        </a>
      </div>
    </div>

    <div class="max-w-2xl mb-gutter-xl flex flex-col gap-gutter-sm">
      <span class="font-label text-label-lg text-light-secondary">Clinical &amp; Consultation Pathways</span>
      <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Assessment &amp; 1-on-1 Developmental Care</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Start with a complimentary baseline observation or book individualized pediatric motor and sensory support.</p>
    </div>

    <div class="reveal grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
      <!-- Plan 1 -->
      <article class="hover-card flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-mono text-mono-sm text-light-secondary">First Step · No Obligation</span>
          <h3 class="font-headline text-headline-md text-light-primary">Baseline Assessment</h3>
          <p class="font-headline text-headline-lg text-light-secondary tabular-nums">Free</p>
          <p class="font-body text-body-md text-light-on-surface-variant">30-minute 1-on-1 evaluation with Dr. Mahesh Sahu at our Khatiwala Tank center.</p>
          <ul class="flex flex-col gap-2 pt-gutter-sm font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Attention &amp; memory style check</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Motor &amp; sensory screening</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Honest track recommendation</li>
          </ul>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-surface-container-low text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-primary-container transition-colors">
          Book Free Slot
        </a>
      </article>

      <!-- Plan 2 -->
      <article class="hover-card flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded-xl bg-light-primary text-light-on-primary shadow-lg">
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-mono text-mono-sm text-light-secondary-container">Most Popular · Ages 5–18</span>
          <h3 class="font-headline text-headline-md text-light-on-primary">Cognitive Foundation Track</h3>
          <p class="font-headline text-headline-lg text-light-secondary-container tabular-nums">12-Week Cycle</p>
          <p class="font-body text-body-md text-light-primary-container">Small guided batches of 4–6 age-matched students for Midbrain, Memory, Speed Reading &amp; NLP.</p>
          <ul class="flex flex-col gap-2 pt-gutter-sm font-body text-body-md text-light-primary-container">
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check</span> Small batch size (4–6 learners)</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check</span> Afternoon, evening &amp; Saturday slots</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check</span> Bi-weekly parent progress reviews</li>
          </ul>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-lg hover:opacity-95 transition-opacity">
          Enquire &amp; Book Demo
        </a>
      </article>

      <!-- Plan 3 -->
      <article class="hover-card flex flex-col justify-between gap-gutter-lg p-gutter-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-mono text-mono-sm text-light-secondary">Individual Care · Ages 2–15</span>
          <h3 class="font-headline text-headline-md text-light-primary">1-on-1 Developmental Care</h3>
          <p class="font-headline text-headline-lg text-light-secondary tabular-nums">Custom Plan</p>
          <p class="font-body text-body-md text-light-on-surface-variant">Personalized pediatric motor, posture, sensory &amp; milestone support led by Dr. Mahesh Sahu (PT).</p>
          <ul class="flex flex-col gap-2 pt-gutter-sm font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Dedicated 1-on-1 clinical sessions</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Flexible 24-hour rescheduling policy</li>
            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check</span> Parent coaching &amp; home exercises</li>
          </ul>
        </div>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-surface-container-low text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-primary-container transition-colors">
          Schedule Evaluation
        </a>
      </article>
    </div>
  </section>
@endsection
