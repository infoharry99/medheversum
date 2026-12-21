@extends('layouts.app')

@section('title', $post['title'] . ' — Medhaversum Gurukulam')
@section('meta_description', $post['excerpt'])

@section('content')
<article class="max-w-[860px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
  <a href="{{ route('blogs') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-primary hover:text-light-secondary mb-6">
    <span>← Back to All Blogs</span>
  </a>

  <header>
    <div class="flex flex-wrap items-center gap-3 font-mono text-mono-sm text-light-secondary">
      <span class="px-3 py-1 rounded-full bg-light-primary-container text-light-primary font-label text-label-sm">{{ $post['category'] }}</span>
      <span>{{ $post['date'] }}</span>
      <span>· By {{ $post['author'] }}</span>
    </div>
    <h1 class="mt-4 font-display text-display-md md:text-display-lg text-light-primary leading-tight">
      {{ $post['title'] }}
    </h1>
    <p class="mt-3 font-body text-body-lg text-light-on-surface-variant">
      {{ $post['excerpt'] }}
    </p>
  </header>

  <div class="mt-8 rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container">
    <img src="{{ $post['image_url'] }}" alt="{{ $post['title'] }}" class="w-full max-h-[420px] object-cover">
  </div>

  <div class="mt-8 space-y-5 font-body text-body-lg text-light-on-surface leading-relaxed">
    @foreach(preg_split("/\r\n|\n|\r/", trim($post['content'])) as $paragraph)
      @if(trim($paragraph) !== '')
        <p>{{ trim($paragraph) }}</p>
      @endif
    @endforeach
  </div>

  <div class="mt-12 p-gutter-xl rounded-xl bg-light-primary text-light-on-primary flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
    <div>
      <p class="font-label text-label-sm text-light-primary-container uppercase tracking-wider">Medhaversum Gurukulam • Indore</p>
      <h2 class="font-title text-title-lg mt-1">Want to see how our programs help your child?</h2>
      <p class="font-body text-body-md text-light-primary-container mt-1">Book a free 30-minute baseline observation with Dr. Mahesh Sahu (PT).</p>
    </div>
    <a href="{{ route('contact') }}#book" class="inline-flex items-center px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-primary-container transition-colors shrink-0">
      Book Free Assessment
    </a>
  </div>
</article>
@endsection
