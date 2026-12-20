@extends('layouts.app')

@section('title', 'Privacy Policy, Terms & Disclaimer — Medhaversum Gurukulam')

@section('content')
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-section">
    <div class="max-w-3xl flex flex-col gap-gutter-sm mb-gutter-xl">
      <span class="font-label text-label-lg text-light-secondary">Center Governance &amp; Parent Trust</span>
      <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">Privacy Policy, Terms &amp; Clinical Disclaimer</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">How Medhaversum Gurukulam protects your family's information, structures enrollment and attendance, and defines the scope of our cognitive and developmental programs.</p>
      <p class="font-mono text-mono-sm text-light-on-surface-variant">Effective Date: December 2026 · Khatiwala Tank, Indore</p>
    </div>

    <!-- Section Filter Tabs -->
    <div class="inline-flex flex-wrap gap-gutter-xs p-1 rounded-full bg-light-surface-container border border-light-outline-variant mb-gutter-xl" role="tablist" aria-label="Policy sections">
      <button type="button" role="tab" aria-selected="true" data-policy-filter="all" class="policy-tab px-gutter-md py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg">All Policies</button>
      <button type="button" role="tab" aria-selected="false" data-policy-filter="privacy" class="policy-tab px-gutter-md py-2 rounded-full text-light-on-surface-variant font-label text-label-lg">Privacy Policy</button>
      <button type="button" role="tab" aria-selected="false" data-policy-filter="terms" class="policy-tab px-gutter-md py-2 rounded-full text-light-on-surface-variant font-label text-label-lg">Terms &amp; Conditions</button>
      <button type="button" role="tab" aria-selected="false" data-policy-filter="disclaimer" class="policy-tab px-gutter-md py-2 rounded-full text-light-on-surface-variant font-label text-label-lg">Clinical Disclaimer</button>
    </div>

    <div class="flex flex-col gap-gutter-lg max-w-4xl">
      <!-- Privacy Policy -->
      <article class="policy-section p-gutter-lg md:p-gutter-xl rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md" data-policy-group="privacy">
        <div class="flex items-center justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Section 01</span>
            <h2 class="font-headline text-headline-md text-light-primary">Privacy Policy</h2>
          </div>
          <span class="material-symbols-outlined text-[24px] text-light-primary" aria-hidden="true">shield_lock</span>
        </div>
        <div class="flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-primary">1. Information We Collect</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">When you book a free assessment or enroll your child, we collect only the details needed for safe guidance: parent or guardian name, phone/WhatsApp number, child's age, and relevant developmental or learning notes shared by you.</p>
          <h3 class="font-title text-title-md text-light-primary pt-gutter-xs">2. Confidentiality &amp; Media Consent</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">We never sell, rent, or share parent or child records with third-party marketers. Classroom photographs or session videos are recorded and published only with explicit written consent from a parent or legal guardian.</p>
          <h3 class="font-title text-title-md text-light-primary pt-gutter-xs">3. Access &amp; Deletion Requests</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">You may request to review, update, or delete your family's intake records at any time by calling +91 98933 62477 or visiting our Khatiwala Tank desk.</p>
        </div>
      </article>

      <!-- Terms & Conditions -->
      <article class="policy-section p-gutter-lg md:p-gutter-xl rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md" data-policy-group="terms">
        <div class="flex items-center justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Section 02</span>
            <h2 class="font-headline text-headline-md text-light-primary">Terms &amp; Conditions</h2>
          </div>
          <span class="material-symbols-outlined text-[24px] text-light-primary" aria-hidden="true">gavel</span>
        </div>
        <div class="flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-primary">1. Enrollment &amp; Batch Placement</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">Batch placement is confirmed following the complimentary baseline assessment so each child joins an age-matched group (4–6 learners) or 1-on-1 schedule.</p>
          <h3 class="font-title text-title-md text-light-primary pt-gutter-xs">2. Attendance &amp; Rescheduling</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">Consistent attendance supports steady cognitive progress. For 1-on-1 developmental appointments, please notify the center at least 24 hours in advance to reschedule without losing a session credit.</p>
          <h3 class="font-title text-title-md text-light-primary pt-gutter-xs">3. Fees &amp; Center Conduct</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">Program fees are communicated transparently before enrollment. Parents and children are expected to maintain a calm, respectful environment across all classrooms and waiting areas.</p>
        </div>
      </article>

      <!-- Clinical & Assessment Disclaimer -->
      <article class="policy-section p-gutter-lg md:p-gutter-xl rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-md" data-policy-group="disclaimer">
        <div class="flex items-center justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary">Section 03</span>
            <h2 class="font-headline text-headline-md text-light-primary">Clinical &amp; Assessment Disclaimer</h2>
          </div>
          <span class="material-symbols-outlined text-[24px] text-light-secondary" aria-hidden="true">medical_information</span>
        </div>
        <div class="flex flex-col gap-gutter-sm">
          <p class="font-body text-body-md text-light-on-surface-variant">Cognitive training programs—including Midbrain Activation, Photographic Memory, Quantum Speed Reading, and Neuro-Linguistic Coaching—are structured educational skill-building tracks designed to support focus, memory, and study confidence.</p>
          <p class="font-body text-body-md text-light-on-surface-variant">Early Child Development, Motor Care, and Sensory Support evaluations are conducted by Dr. Mahesh Sahu (PT) within the scope of pediatric physiotherapy and developmental care. These services do not replace emergency medical care or specialized psychiatric diagnosis.</p>
        </div>
      </article>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    (function () {
      const tabs = document.querySelectorAll('.policy-tab');
      const sections = document.querySelectorAll('.policy-section');
      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          const filter = tab.getAttribute('data-policy-filter');
          tabs.forEach(function (t) {
            const active = t === tab;
            t.setAttribute('aria-selected', active ? 'true' : 'false');
            t.classList.toggle('bg-light-primary', active);
            t.classList.toggle('text-light-on-primary', active);
            t.classList.toggle('text-light-on-surface-variant', !active);
          });
          sections.forEach(function (sec) {
            const grp = sec.getAttribute('data-policy-group');
            sec.hidden = !(filter === 'all' || grp === filter);
          });
        });
      });
    })();
  </script>
@endpush
