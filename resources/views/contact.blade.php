@extends('layouts.app')

@section('title', 'Contact & Book Free Assessment — Medhaversum Gurukulam, Indore')

@section('content')
  <section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl pt-section-sm md:pt-section pb-section">
    <div class="max-w-2xl flex flex-col gap-gutter-sm mb-gutter-xl">
      <span class="font-label text-label-lg text-light-secondary">Khatiwala Tank, Indore · Mon–Sat 09:00 AM – 08:00 PM</span>
      <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">Contact &amp; Book a Free Assessment</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">Visit our center near Brilliant School, call our direct helpline, or reserve a complimentary 30-minute baseline assessment for your child.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <!-- Contact Details -->
      <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-md p-gutter-lg rounded-lg bg-light-surface-container-low border border-light-outline-variant">
          <div class="flex items-start gap-gutter-md">
            <span class="material-symbols-outlined text-[22px] text-light-secondary shrink-0 mt-0.5" aria-hidden="true">location_on</span>
            <div>
              <h2 class="font-title text-title-md text-light-on-surface">Medhaversum Gurukulam (Talent Gurukul)</h2>
              <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">584-C / 562 Khatiwala Tank, Near Brilliant School, Indore, Madhya Pradesh 452001</p>
            </div>
          </div>

          <div class="flex items-start gap-gutter-md">
            <span class="material-symbols-outlined text-[22px] text-light-secondary shrink-0 mt-0.5" aria-hidden="true">schedule</span>
            <div>
              <h2 class="font-title text-title-md text-light-on-surface">Center Timings</h2>
              <p class="font-mono text-mono-sm text-light-on-surface-variant mt-gutter-xs tabular-nums">Mon – Sat · 09:00 AM – 08:00 PM</p>
              <p class="font-body text-body-md text-light-on-surface-variant mt-1">Afternoon, evening &amp; Saturday batches available around school hours.</p>
            </div>
          </div>

          <div class="flex items-start gap-gutter-md">
            <span class="material-symbols-outlined text-[22px] text-light-secondary shrink-0 mt-0.5" aria-hidden="true">call</span>
            <div>
              <h2 class="font-title text-title-md text-light-on-surface">Direct Helpline &amp; WhatsApp</h2>
              <p class="font-mono text-mono-sm text-light-on-surface-variant mt-gutter-xs tabular-nums">+91 98933 62477</p>
            </div>
          </div>

          <div class="pt-gutter-xs flex flex-wrap gap-gutter-sm">
            <a href="tel:+919893362477" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-lg transition-colors hover:opacity-90">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>
              <span>Call Now</span>
            </a>
            <a href="https://wa.me/919893362477?text=Hello%20Medhaversum%20Gurukulam%2C%20I%20would%20like%20to%20book%20a%20free%20child%20assessment." target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-[#25D366] text-white font-label text-label-lg transition-opacity hover:opacity-90">
              <span>WhatsApp Us</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Assessment Booking Form -->
      <div id="book" class="lg:col-span-7 p-gutter-lg md:p-gutter-xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
        <h2 class="font-headline text-headline-md text-light-primary mb-gutter-xs">Book a Free Child Assessment</h2>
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

        <form id="assessment-form" method="POST" action="{{ route('assessments.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          @csrf
          <input type="hidden" name="redirect_to" value="contact">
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
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors hover:opacity-90">
              <span>Book Free Assessment</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
@endsection
