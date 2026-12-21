@extends('layouts.app')

@section('title', 'Blogs & Parenting Insights — Medhaversum Gurukulam')
@section('meta_description', 'Read parenting articles, brain training guides, screen-time solutions, and holistic child development insights from Dr. Mahesh Sahu (PT) and Medhaversum Gurukulam.')

@section('content')
<section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
  <header class="max-w-2xl">
    <p class="font-label text-label-md text-light-secondary uppercase tracking-wider mb-3">Insights &amp; Guides</p>
    <h1 class="font-display text-display-md md:text-display-lg text-light-primary">Gurukulam Blogs</h1>
    <p class="mt-3 font-body text-body-lg text-light-on-surface-variant leading-relaxed">
      Practical articles on concentration, reducing screen time, Blindfold Activities, Yoga Nidra, and holistic child development.
    </p>
  </header>

  <!-- Category Filters -->
  <div class="mt-8 flex flex-wrap gap-2" role="tablist" aria-label="Filter blogs by category">
    <button type="button" data-blog-filter="all" aria-selected="true" class="program-tab px-4 py-2 rounded-full border border-light-outline-variant font-label text-label-md bg-light-primary text-light-on-primary transition-colors">
      All Articles
    </button>
    @foreach($categories as $category)
      <button type="button" data-blog-filter="{{ $category }}" aria-selected="false" class="program-tab px-4 py-2 rounded-full border border-light-outline-variant font-label text-label-md bg-light-surface-container-low text-light-on-surface-variant hover:text-light-primary transition-colors">
        {{ $category }}
      </button>
    @endforeach
  </div>

  <!-- Blog Cards -->
  <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
    @foreach($posts as $post)
      <article data-blog-card data-category="{{ $post['category'] }}" class="hover-card rounded-xl overflow-hidden bg-light-surface-container-low border border-light-outline-variant flex flex-col">
        <a href="{{ route('blogs.show', $post['slug']) }}" class="block aspect-[16/10] overflow-hidden bg-light-surface-container">
          <img src="{{ $post['image_url'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
        </a>
        <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-4">
          <div>
            <div class="flex items-center justify-between gap-2 text-light-secondary font-mono text-mono-sm">
              <span>{{ $post['category'] }}</span>
              <span>{{ $post['date'] }}</span>
            </div>
            <h2 class="mt-2 font-title text-title-lg text-light-primary leading-snug">
              <a href="{{ route('blogs.show', $post['slug']) }}" class="hover:underline">{{ $post['title'] }}</a>
            </h2>
            <p class="mt-2 font-body text-body-sm text-light-on-surface-variant leading-relaxed">{{ $post['excerpt'] }}</p>
          </div>

          <div class="pt-3 border-t border-light-outline-variant/60 flex items-center justify-between gap-2">
            <a href="{{ route('blogs.show', $post['slug']) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">
              Read Article →
            </a>
          </div>
        </div>
      </article>
    @endforeach
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('[data-blog-filter]');
    const cards = document.querySelectorAll('[data-blog-card]');

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const selected = btn.getAttribute('data-blog-filter');
        filterBtns.forEach((b) => b.setAttribute('aria-selected', b === btn ? 'true' : 'false'));
        cards.forEach((card) => {
          const match = selected === 'all' || card.getAttribute('data-category') === selected;
          card.hidden = !match;
        });
      });
    });
  });
</script>
@endsection
