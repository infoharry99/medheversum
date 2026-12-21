@extends('layouts.app')

@section('title', 'Photo Gallery — Medhaversum Gurukulam')
@section('meta_description', 'Browse and upload photos from Medhaversum Gurukulam Sunday Mega Classes, Blindfold Activities, Yoga & Meditation, and Summer Camps.')

@section('content')
<section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
  <header class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
    <div class="max-w-2xl">
      <p class="font-label text-label-md text-light-secondary uppercase tracking-wider mb-3">Gurukulam Moments</p>
      <h1 class="font-display text-display-md md:text-display-lg text-light-primary">Photo Gallery</h1>
      <p class="mt-3 font-body text-body-lg text-light-on-surface-variant leading-relaxed">
        Glimpses of our Sunday Offline Mega Classes, Blindfold Reading demonstrations, Yoga &amp; Meditation sessions, and Summer Camp activities.
      </p>
    </div>
    <button
      id="toggle-upload-btn"
      type="button"
      aria-expanded="{{ $errors->any() || request()->boolean('upload') ? 'true' : 'false' }}"
      aria-controls="upload-panel"
      class="inline-flex items-center justify-center gap-2 px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors shrink-0"
    >
      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_a_photo</span>
      <span>Add Photo</span>
    </button>
  </header>

  @if(session('gallery_success'))
    <div class="mt-6 p-gutter-md rounded-lg bg-light-primary-container/60 border border-light-primary text-light-primary font-body text-body-md">
      {{ session('gallery_success') }}
    </div>
  @endif

  <!-- Upload Photo Form -->
  <div id="upload-panel" @if(!$errors->any() && !request()->boolean('upload')) hidden @endif class="mt-8 p-gutter-lg md:p-gutter-xl rounded-xl bg-light-surface-container-low border border-light-outline-variant">
    <div class="flex items-center justify-between gap-4 mb-4">
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Upload New Gallery Photo</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant">Supports JPG, PNG, or WEBP up to 5 MB.</p>
      </div>
      <button id="close-upload-btn" type="button" class="text-light-on-surface-variant hover:text-light-primary font-label text-label-md">Close ✕</button>
    </div>

    @if($errors->any())
      <div class="mb-4 p-gutter-md rounded-md bg-red-50 border border-red-200 text-red-800 font-body text-body-sm">
        <ul class="list-disc pl-5 space-y-1">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
      @csrf
      <div>
        <label for="gallery-title" class="block font-label text-label-md text-light-primary mb-1.5">Photo Title *</label>
        <input id="gallery-title" name="title" type="text" required maxlength="160" value="{{ old('title') }}" placeholder="e.g. Blindfold Newspaper Reading — Sunday Batch" class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:outline-none focus:border-light-primary">
      </div>

      <div>
        <label for="gallery-category" class="block font-label text-label-md text-light-primary mb-1.5">Category *</label>
        <select id="gallery-category" name="category" required class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:outline-none focus:border-light-primary">
          @foreach($categories as $category)
            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="gallery-photo" class="block font-label text-label-md text-light-primary mb-1.5">Choose Photo *</label>
        <input id="gallery-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-sm text-light-on-surface">
      </div>

      <div>
        <label for="gallery-caption" class="block font-label text-label-md text-light-primary mb-1.5">Short Caption (Optional)</label>
        <input id="gallery-caption" name="caption" type="text" maxlength="300" value="{{ old('caption') }}" placeholder="Brief description of the activity or event" class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:outline-none focus:border-light-primary">
      </div>

      <div class="md:col-span-2 flex justify-end pt-2">
        <button type="submit" class="inline-flex items-center gap-2 px-gutter-xl py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">cloud_upload</span>
          <span>Upload to Gallery</span>
        </button>
      </div>
    </form>
  </div>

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

          @if(!empty($photo['uploaded']) && !empty($photo['id']))
            <form action="{{ route('gallery.destroy', $photo['id']) }}" method="POST" onsubmit="return confirm('Remove this photo from the gallery?');" class="pt-2 border-t border-light-outline-variant/60 flex justify-end">
              @csrf
              @method('DELETE')
              <button type="submit" class="inline-flex items-center gap-1 font-label text-label-sm text-red-700 hover:text-red-900">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                <span>Remove</span>
              </button>
            </form>
          @endif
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
    const toggleBtn = document.getElementById('toggle-upload-btn');
    const closeUploadBtn = document.getElementById('close-upload-btn');
    const uploadPanel = document.getElementById('upload-panel');

    const setUploadOpen = (open) => {
      if (!uploadPanel || !toggleBtn) return;
      uploadPanel.hidden = !open;
      toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggleBtn?.addEventListener('click', () => setUploadOpen(uploadPanel.hidden));
    closeUploadBtn?.addEventListener('click', () => setUploadOpen(false));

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
