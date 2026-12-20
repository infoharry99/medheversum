@extends('layouts.app')

@section('title', 'Student Protocols & Rules — Medhaversum Gurukulam')
@section('meta_description', 'Official Medhaversum Gurukulam student protocols covering attendance, 24-hour leave policy, non-refundable fees, missed sessions, healthy food policy, dress code, and active participation.')

@section('content')
<section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
  <header class="max-w-3xl">
    <p class="font-label text-label-md text-light-secondary uppercase tracking-wider mb-3">Together for a Brighter Future</p>
    <h1 class="font-display text-display-md md:text-display-lg text-light-primary">Medhaversum Gurukulam Protocols</h1>
    <p class="mt-4 font-body text-body-lg text-light-on-surface-variant leading-relaxed">
      To maintain a focused, disciplined, and joyful learning atmosphere during our online sessions and Sunday Offline Mega Classes, all students and parents follow these 7 official Gurukulam protocols.
    </p>
    <p class="mt-2 font-title text-title-md text-light-secondary">“Discipline Today... Success Tomorrow...”</p>
  </header>

  <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
    <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex gap-4">
      <div class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-title text-title-lg shrink-0">1</div>
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Attendance &amp; Punctuality</h2>
        <ul class="mt-2 space-y-1.5 font-body text-body-md text-light-on-surface-variant list-disc pl-5">
          <li><strong>100% Attendance</strong> is mandatory for all students.</li>
          <li>Students must arrive at the centre at least <strong>10 minutes before</strong> the scheduled time.</li>
        </ul>
      </div>
    </article>

    <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex gap-4">
      <div class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-title text-title-lg shrink-0">2</div>
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Leave Policy</h2>
        <ul class="mt-2 space-y-1.5 font-body text-body-md text-light-on-surface-variant list-disc pl-5">
          <li>If your child is absent, prior approval must be taken at least <strong>24 hours in advance</strong>.</li>
        </ul>
      </div>
    </article>

    <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex gap-4">
      <div class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-title text-title-lg shrink-0">3</div>
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Fees Policy</h2>
        <ul class="mt-2 space-y-1.5 font-body text-body-md text-light-on-surface-variant list-disc pl-5">
          <li>Fees are strictly <strong>Non-Refundable</strong>.</li>
          <li>Once registration is completed, you must pay the fees after trial batches (free trial sessions).</li>
          <li>No refunds will be granted under any circumstances, including dissatisfaction or personal reasons.</li>
          <li>Retain your payment receipt as proof of enrollment. No claims will be entertained without it.</li>
        </ul>
      </div>
    </article>

    <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex gap-4">
      <div class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-title text-title-lg shrink-0">4</div>
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Miss Sessions</h2>
        <ul class="mt-2 space-y-1.5 font-body text-body-md text-light-on-surface-variant list-disc pl-5">
          <li>Missed sessions will be rescheduled in special cases; however, fees will not be refunded.</li>
          <li>If the institute cancels any session or course, rescheduling will be arranged.</li>
          <li>Paid fees cannot be transferred to another individual or applied to other programs.</li>
        </ul>
      </div>
    </article>

    <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex gap-4">
      <div class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-title text-title-lg shrink-0">5</div>
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Food Policy</h2>
        <ul class="mt-2 space-y-1.5 font-body text-body-md text-light-on-surface-variant list-disc pl-5">
          <li>Lunch is to be brought by all students as lunch is held in the classroom during Sunday Mega Classes.</li>
          <li>Please provide <strong>healthy food only</strong> — strictly <strong>no junk food</strong>.</li>
          <li>Follow the lunch break schedule and eat accordingly.</li>
        </ul>
      </div>
    </article>

    <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex gap-4">
      <div class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-title text-title-lg shrink-0">6</div>
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Dress Code</h2>
        <ul class="mt-2 space-y-1.5 font-body text-body-md text-light-on-surface-variant list-disc pl-5">
          <li>Come in normal, relaxed fit attire — like <strong>lower &amp; T-shirt</strong>.</li>
          <li>Wear comfortable and decent clothes in which the student feels relaxed during Yoga, Pranayama, and physical activities.</li>
        </ul>
      </div>
    </article>

    <article class="hover-card p-gutter-lg rounded-xl bg-light-surface-container-low border border-light-outline-variant flex gap-4 md:col-span-2">
      <div class="w-11 h-11 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-title text-title-lg shrink-0">7</div>
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Participation in Activities</h2>
        <ul class="mt-2 space-y-1.5 font-body text-body-md text-light-on-surface-variant list-disc pl-5">
          <li>All students must actively participate in all activities.</li>
          <li>If your child is unable to take part in any activity, kindly mention the reason in advance. However, if the activity is compulsory, we will ensure participation.</li>
        </ul>
      </div>
    </article>
  </div>

  <div class="mt-12 p-gutter-xl rounded-xl bg-light-primary text-light-on-primary flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
    <div>
      <p class="font-label text-label-sm text-light-primary-container uppercase tracking-wider">Learn • Grow • Excel</p>
      <h2 class="font-title text-title-lg mt-1">Have questions about Sunday Offline Classes or Protocols?</h2>
      <p class="font-body text-body-md text-light-primary-container mt-1">Review our 4-Sunday Offline Class Schedule or contact our Khatiwala Tank, Indore centre.</p>
    </div>
    <div class="flex flex-wrap gap-3 shrink-0">
      <a href="{{ route('classes') }}" class="inline-flex items-center px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
        View Sunday Schedule
      </a>
      <a href="{{ route('contact') }}" class="inline-flex items-center px-gutter-lg py-3 rounded-full border border-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary-container/10 transition-colors">
        Contact Us
      </a>
    </div>
  </div>
</section>
@endsection
