@extends('layouts.app')

@section('title', 'Online & Offline Classes — Medhaversum Gurukulam, Indore')

@section('content')
  <!-- Page Header -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-section-sm">
    <div class="max-w-3xl flex flex-col gap-gutter-sm animate-hero">
      <span class="font-label text-label-lg text-light-secondary">Hybrid Learning Model · Live Online + Khatiwala Tank Center</span>
      <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">Online &amp; Offline Classes</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">Designed around school hours: structured live online Brain Optimization sessions four evenings a week, paired with high-energy offline Sunday Mega Classes and 1-on-1 clinical care at our Indore center.</p>
    </div>
  </section>

  <!-- Side-by-Side Comparison: Online vs Offline -->
  <section class="bg-light-surface-container-low border-y border-light-outline-variant py-section-sm md:py-section">
    <div class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
      <!-- Online Classes Card -->
      <article class="hover-card flex flex-col justify-between gap-gutter-lg p-gutter-lg md:p-gutter-xl rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-md">
          <div class="flex items-start justify-between gap-gutter-md">
            <div>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-mono text-mono-sm">Live Online Batches</span>
              <h2 class="font-headline text-headline-md text-light-primary mt-gutter-sm">Regular Online Classes</h2>
            </div>
            <div class="w-12 h-12 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">laptop_chromebook</span>
            </div>
          </div>

          <div class="p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
            <p class="font-mono text-mono-sm text-light-secondary">Weekday Schedule</p>
            <p class="font-title text-title-lg text-light-on-surface">Mon, Wed, Thu &amp; Fri · 5:00 PM – 6:30 PM</p>
            <p class="font-body text-body-md text-light-on-surface-variant">1.5 Hours per live interactive session from home</p>
          </div>

          <ul class="flex flex-col gap-2.5 font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check_circle</span> Mid-Brain Activation, Photographic Memory &amp; Speed Reading</li>
            <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check_circle</span> NLP Techniques &amp; Tricks, Vedic Maths Tricks &amp; Smart Study</li>
            <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check_circle</span> Regular small tasks &amp; guided home practice activities</li>
            <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-light-secondary mt-0.5" aria-hidden="true">check_circle</span> Zero travel time — join comfortably after school hours</li>
          </ul>
        </div>

        <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-sm text-light-secondary">Included in 3M, 6M &amp; 12M Tracks</span>
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-90 transition-opacity">
            <span>Book Free Demo</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>

      <!-- Offline Classes Card -->
      <article class="hover-card flex flex-col justify-between gap-gutter-lg p-gutter-lg md:p-gutter-xl rounded-xl bg-light-primary text-light-on-primary shadow-lg">
        <div class="flex flex-col gap-gutter-md">
          <div class="flex items-start justify-between gap-gutter-md">
            <div>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary text-light-on-secondary font-mono text-mono-sm">In-Person · Khatiwala Tank, Indore</span>
              <h2 class="font-headline text-headline-md text-light-on-primary mt-gutter-sm">Offline Classes &amp; Sunday Mega Class</h2>
            </div>
            <div class="w-12 h-12 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[24px]" aria-hidden="true">groups</span>
            </div>
          </div>

          <div class="p-gutter-md rounded-lg bg-light-on-primary/10 border border-light-on-primary/20 flex flex-col gap-1">
            <p class="font-mono text-mono-sm text-light-secondary-container">Sunday Mega Class + Center Hours</p>
            <p class="font-title text-title-lg text-light-on-primary">Sunday Mega Class: 2.5 Hours (Offline with Children)</p>
            <p class="font-body text-body-md text-light-primary-container">Weekday Center Visits (Mon–Sat, 9 AM – 8 PM) for 1-on-1 Care &amp; DMIT</p>
          </div>

          <ul class="flex flex-col gap-2.5 font-body text-body-md text-light-primary-container">
            <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check_circle</span> Blindfold Chess, Blindfold Recognition &amp; group brain games</li>
            <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check_circle</span> Stage-fear removal, public speaking &amp; Seven Chakras Balance</li>
            <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check_circle</span> 1-on-1 Pediatric Motor &amp; Sensory Care with Dr. Mahesh Sahu (PT)</li>
            <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-light-secondary-container mt-0.5" aria-hidden="true">check_circle</span> DMIT Thumb-Print Scan &amp; Expert Parent Counselling</li>
          </ul>
        </div>

        <div class="pt-gutter-md border-t border-light-on-primary/20 flex flex-wrap items-center justify-between gap-gutter-sm">
          <span class="font-mono text-mono-sm text-light-secondary-container">584-C / 562 Khatiwala Tank, Indore</span>
          <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 px-gutter-lg py-2.5 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-lg hover:opacity-95 transition-opacity">
            <span>Schedule Center Visit</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </article>
    </div>
  </section>

  <!-- Weekly Class Rhythm -->
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
    <div class="max-w-2xl mb-gutter-xl flex flex-col gap-gutter-sm">
      <span class="font-label text-label-lg text-light-secondary">Weekly Timetable</span>
      <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">How Your Child's Week Flows</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">A balanced rhythm combining 4 live online weekday classes with hands-on Sunday offline practice and optional weekday center sessions.</p>
    </div>

    <div class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
      <article class="hover-card p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-light-secondary">Mon · Wed · Thu · Fri</span>
        <h3 class="font-title text-title-lg text-light-primary">Live Online Class</h3>
        <p class="font-title text-title-md text-light-on-surface tabular-nums">5:00 PM – 6:30 PM</p>
        <p class="font-body text-body-md text-light-on-surface-variant">1.5-hour guided brain optimization, memory, speed reading &amp; Vedic Maths drills.</p>
      </article>

      <article class="hover-card p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-light-secondary">Tue &amp; Sat (Offline)</span>
        <h3 class="font-title text-title-lg text-light-primary">1-on-1 Care &amp; DMIT</h3>
        <p class="font-title text-title-md text-light-on-surface tabular-nums">09:00 AM – 08:00 PM</p>
        <p class="font-body text-body-md text-light-on-surface-variant">Free 30-min baseline observations, pediatric motor/sensory care &amp; DMIT counselling.</p>
      </article>

      <article class="hover-card p-gutter-lg rounded-lg bg-light-surface-container-lowest border-2 border-light-secondary flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-light-secondary">Sunday (Offline)</span>
        <h3 class="font-title text-title-lg text-light-primary">Sunday Mega Class</h3>
        <p class="font-title text-title-md text-light-on-surface tabular-nums">2.5 Hours In-Person</p>
        <p class="font-body text-body-md text-light-on-surface-variant">Blindfold Chess, group confidence activities, Seven Chakras Balance &amp; practice tasks.</p>
      </article>

      <article class="hover-card p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-2">
        <span class="font-mono text-mono-sm text-light-secondary">12-Month Track Bonus</span>
        <h3 class="font-title text-title-lg text-light-primary">Free Summer Camp</h3>
        <p class="font-title text-title-md text-light-on-surface tabular-nums">35–40 Days Included</p>
        <p class="font-body text-body-md text-light-on-surface-variant">Intensive fun-filled offline &amp; activity camp included free with the 12-Month Course.</p>
      </article>
    </div>

    <!-- Monthly Sunday Offline Class Schedule (4 Sundays) -->
    <div id="sunday-schedule" class="mt-14 pt-12 border-t border-light-outline-variant">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
          <p class="font-label text-label-md text-light-secondary uppercase tracking-wider">Four Sundays • Learning, Wellness &amp; Holistic Development</p>
          <h2 class="mt-2 font-display text-display-sm md:text-display-md text-light-primary">Monthly Sunday Offline Class Schedule</h2>
          <p class="mt-2 font-body text-body-md text-light-on-surface-variant max-w-2xl">
            Every Sunday offline mega class follows a structured Class Exercise Chart with Pre-Lunch spiritual/physical sessions, a healthy classroom Lunch Break, and Post-Lunch deep relaxation &amp; Yoga Nidra.
          </p>
        </div>
        <a href="{{ route('protocols') }}" class="inline-flex items-center px-gutter-md py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-primary font-label text-label-md hover:bg-light-primary-container/40 transition-colors shrink-0">
          View 7 Student Protocols →
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
        <!-- First Sunday -->
        <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-4">
          <div class="flex items-center justify-between gap-2">
            <span class="px-3 py-1 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">1st Sunday</span>
            <span class="font-mono text-mono-sm text-light-secondary">Class Exercise Chart</span>
          </div>
          <h3 class="font-title text-title-lg text-light-primary">First Sunday Schedule</h3>
          <div>
            <p class="font-label text-label-sm text-light-secondary uppercase tracking-wider mb-2">Pre-Lunch Sessions</p>
            <ol class="space-y-1 font-body text-body-sm text-light-on-surface list-decimal pl-5">
              <li>Geeta Updesh</li>
              <li>Om Chanting</li>
              <li>Pranayama</li>
              <li>Physical Activity</li>
              <li>Story Telling</li>
              <li>Fun Games / Moral Games / Memory Games</li>
            </ol>
          </div>
          <div class="px-3 py-1.5 rounded-md bg-light-primary-container/50 text-light-primary font-label text-label-sm text-center">
            LUNCH BREAK (Healthy Classroom Lunch — No Junk Food)
          </div>
          <div>
            <p class="font-label text-label-sm text-light-secondary uppercase tracking-wider mb-2">Post-Lunch Sessions</p>
            <ol start="7" class="space-y-1 font-body text-body-sm text-light-on-surface list-decimal pl-5">
              <li>Relaxation</li>
              <li>Sitting Yoga</li>
              <li>Trataka</li>
              <li>Cool Down Yoga</li>
              <li>Eye Exercise</li>
              <li>Yoga Nidra</li>
            </ol>
          </div>
        </article>

        <!-- Second Sunday -->
        <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-4">
          <div class="flex items-center justify-between gap-2">
            <span class="px-3 py-1 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">2nd Sunday</span>
            <span class="font-mono text-mono-sm text-light-secondary">Class Exercise Chart</span>
          </div>
          <h3 class="font-title text-title-lg text-light-primary">Second Sunday Schedule</h3>
          <div>
            <p class="font-label text-label-sm text-light-secondary uppercase tracking-wider mb-2">Pre-Lunch Sessions</p>
            <ol class="space-y-1 font-body text-body-sm text-light-on-surface list-decimal pl-5">
              <li>Prayer / Kabir Ke Dohe</li>
              <li>Mantras + Meditation</li>
              <li>Surya Namaskar</li>
              <li>Zumba</li>
              <li>Introduction</li>
              <li>Gaming</li>
            </ol>
          </div>
          <div class="px-3 py-1.5 rounded-md bg-light-primary-container/50 text-light-primary font-label text-label-sm text-center">
            LUNCH BREAK (Healthy Classroom Lunch — No Junk Food)
          </div>
          <div>
            <p class="font-label text-label-sm text-light-secondary uppercase tracking-wider mb-2">Post-Lunch Sessions</p>
            <ol start="7" class="space-y-1 font-body text-body-sm text-light-on-surface list-decimal pl-5">
              <li>Relaxation / Sunshine</li>
              <li>Sudarshan Kriya</li>
              <li>Eye Exercise</li>
              <li>Quiz</li>
              <li>Cool Down Yoga</li>
              <li>Yoga Nidra</li>
            </ol>
          </div>
        </article>

        <!-- Third Sunday -->
        <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-4">
          <div class="flex items-center justify-between gap-2">
            <span class="px-3 py-1 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">3rd Sunday</span>
            <span class="font-mono text-mono-sm text-light-secondary">Class Exercise Chart</span>
          </div>
          <h3 class="font-title text-title-lg text-light-primary">Third Sunday Schedule</h3>
          <div>
            <p class="font-label text-label-sm text-light-secondary uppercase tracking-wider mb-2">Pre-Lunch Sessions</p>
            <ol class="space-y-1 font-body text-body-sm text-light-on-surface list-decimal pl-5">
              <li>Prayer / Ramayan</li>
              <li>Seven Chakra Activation</li>
              <li>Ashtang Yoga</li>
              <li>Dance</li>
              <li>Thought of the Day</li>
              <li>Gaming</li>
            </ol>
          </div>
          <div class="px-3 py-1.5 rounded-md bg-light-primary-container/50 text-light-primary font-label text-label-sm text-center">
            LUNCH BREAK (Healthy Classroom Lunch — No Junk Food)
          </div>
          <div>
            <p class="font-label text-label-sm text-light-secondary uppercase tracking-wider mb-2">Post-Lunch Sessions</p>
            <ol start="7" class="space-y-1 font-body text-body-sm text-light-on-surface list-decimal pl-5">
              <li>Relaxing Yoga</li>
              <li>Trataka</li>
              <li>Brainwave Concentration</li>
              <li>Eye Exercise</li>
              <li>Free Yoga</li>
              <li>Cool-Down Yoga</li>
              <li>Yoga Nidra</li>
            </ol>
          </div>
        </article>

        <!-- Fourth Sunday -->
        <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-4">
          <div class="flex items-center justify-between gap-2">
            <span class="px-3 py-1 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm">4th Sunday</span>
            <span class="font-mono text-mono-sm text-light-secondary">Class Exercise Chart</span>
          </div>
          <h3 class="font-title text-title-lg text-light-primary">Fourth Sunday Schedule</h3>
          <div>
            <p class="font-label text-label-sm text-light-secondary uppercase tracking-wider mb-2">Pre-Lunch Sessions</p>
            <ol class="space-y-1 font-body text-body-sm text-light-on-surface list-decimal pl-5">
              <li>Prayer / महामृत्युंजय मंत्र</li>
              <li>Mantra Chanting</li>
              <li>Om Chanting</li>
              <li>Meditation</li>
              <li>Yoga</li>
              <li>Art and Craft</li>
              <li>Joke of the Day</li>
            </ol>
          </div>
          <div class="px-3 py-1.5 rounded-md bg-light-primary-container/50 text-light-primary font-label text-label-sm text-center">
            LUNCH BREAK (Healthy Classroom Lunch — No Junk Food)
          </div>
          <div>
            <p class="font-label text-label-sm text-light-secondary uppercase tracking-wider mb-2">Post-Lunch Sessions</p>
            <ol start="8" class="space-y-1 font-body text-body-sm text-light-on-surface list-decimal pl-5">
              <li>Naam Jap</li>
              <li>Sunshine</li>
              <li>Galaxy Travelling / Yoga Nidra</li>
            </ol>
          </div>
        </article>
      </div>
    </div>

    <!-- Bottom CTA -->
    <div class="mt-section-sm rounded-xl bg-light-surface-container-low border border-light-outline-variant p-gutter-lg md:p-gutter-xl flex flex-wrap items-center justify-between gap-gutter-lg">
      <div>
        <h2 class="font-headline text-headline-md text-light-primary">Ready to experience both Online &amp; Sunday Mega Classes?</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Book a free 30-minute baseline observation or check 3, 6 &amp; 12-month course offer fees.</p>
      </div>
      <div class="flex flex-wrap gap-gutter-sm">
        <a href="{{ route('plans') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-primary-container transition-colors">
          <span>View Course Fees</span>
        </a>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:opacity-90 transition-opacity">
          <span>Book Free Assessment</span>
        </a>
      </div>
    </div>
  </section>
@endsection
