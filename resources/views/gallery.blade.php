@extends('layouts.app')

@section('title', 'Photo Gallery — Medhaversum Gurukulam')
@section('meta_description', 'Browse photos from Medhaversum Gurukulam Sunday Mega Classes, Blindfold Activities, Yoga & Meditation, and Summer Camps.')

@section('content')
<section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
  <header class="max-w-2xl">
    <p class="font-label text-label-md text-light-secondary uppercase tracking-wider mb-3">Gurukulam Moments</p>
    <h1 class="font-display text-display-md md:text-display-lg text-light-primary">Photo Gallery</h1>
    <p class="mt-3 font-body text-body-lg text-light-on-surface-variant leading-relaxed">
      Glimpses of our Sunday Offline Mega Classes, Blindfold Reading demonstrations, Yoga &amp; Meditation sessions, and Summer Camp activities.
    </p>
  </header>

  <!-- Category Filters -->
  <div class="mt-8 flex flex-wrap gap-2" role="tablist" aria-label="Filter gallery by category">
    <button type="button" data-gallery-filter="all" aria-selected="true" class="program-tab px-4 py-2 rounded-full border border-light-outline-variant font-label text-label-md bg-light-primary text-light-on-primary transition-colors">
      All Photos
    </button>
    @foreach($categories as $category)
      <button type="button" data-gallery-filter="{{ $category }}" aria-selected="false" class="program-tab px-4 py-2 rounded-full border border-light-outline-variant font-label text-label-md bg-light-surface-container-low text-light-on-surface-variant hover:text-light-primary transition-colors">
        {{ $category }}
      </button>
    @endforeach
  </div>

  <!-- Gallery Grid -->
  <div id="gallery-grid" class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
    @foreach($photos as $photo)
      <article data-gallery-card data-category="{{ $photo['category'] }}" class="hover-card rounded-xl overflow-hidden bg-light-surface-container-low border border-light-outline-variant flex flex-col">
        <button
          type="button"
          class="group relative aspect-[4/3] w-full overflow-hidden bg-light-surface-container text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary"
          data-lightbox-open
          data-lightbox-src="{{ $photo['url'] }}"
          data-lightbox-title="{{ $photo['title'] }}"
          data-lightbox-category="{{ $photo['category'] }}"
          data-lightbox-caption="{{ $photo['caption'] ?? '' }}"
        >
          <img src="{{ $photo['url'] }}" alt="{{ $photo['title'] }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
          <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-light-primary/90 text-light-on-primary font-label text-label-sm">
            {{ $photo['category'] }}
          </span>
        </button>

        <div class="p-gutter-md flex-1 flex flex-col justify-between gap-3">
          <div>
            <h2 class="font-title text-title-md text-light-primary">{{ $photo['title'] }}</h2>
            @if(!empty($photo['caption']))
              <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">{{ $photo['caption'] }}</p>
            @endif
          </div>
        </div>
      </article>
    @endforeach
  </div>
</section>

<!-- Lightbox Modal -->
<div id="gallery-lightbox" hidden class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
  <div class="relative max-w-3xl w-full rounded-xl overflow-hidden bg-light-surface-container-lowest shadow-2xl">
    <button id="lightbox-close" type="button" aria-label="Close photo preview" class="absolute top-3 right-3 z-10 w-10 h-10 rounded-full bg-black/70 text-white flex items-center justify-center hover:bg-black">
      <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
    </button>
    <img id="lightbox-img" src="" alt="" class="w-full max-h-[70vh] object-contain bg-black">
    <div class="p-gutter-lg">
      <p id="lightbox-category" class="font-mono text-mono-sm text-light-secondary uppercase"></p>
      <h3 id="lightbox-title" class="font-title text-title-lg text-light-primary mt-1"></h3>
      <p id="lightbox-caption" class="font-body text-body-md text-light-on-surface-variant mt-1"></p>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('[data-gallery-filter]');
    const cards = document.querySelectorAll('[data-gallery-card]');

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const selected = btn.getAttribute('data-gallery-filter');
        filterBtns.forEach((b) => b.setAttribute('aria-selected', b === btn ? 'true' : 'false'));
        cards.forEach((card) => {
          const match = selected === 'all' || card.getAttribute('data-category') === selected;
          card.hidden = !match;
        });
      });
    });

    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxCat = document.getElementById('lightbox-category');
    const lightboxCap = document.getElementById('lightbox-caption');
    const lightboxClose = document.getElementById('lightbox-close');

    document.querySelectorAll('[data-lightbox-open]').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        lightboxImg.src = trigger.dataset.lightboxSrc || '';
        lightboxImg.alt = trigger.dataset.lightboxTitle || '';
        lightboxTitle.textContent = trigger.dataset.lightboxTitle || '';
        lightboxCat.textContent = trigger.dataset.lightboxCategory || '';
        lightboxCap.textContent = trigger.dataset.lightboxCaption || '';
        lightbox.hidden = false;
      });
    });

    const closeLightbox = () => { lightbox.hidden = true; };
    lightboxClose?.addEventListener('click', closeLightbox);
    lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !lightbox.hidden) closeLightbox(); });
  });
</script>
@endsection
