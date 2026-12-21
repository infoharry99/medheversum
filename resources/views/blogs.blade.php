@extends('layouts.app')

@section('title', 'Blogs & Parenting Insights — Medhaversum Gurukulam')
@section('meta_description', 'Read parenting articles, brain training guides, screen-time solutions, and holistic child development insights from Dr. Mahesh Sahu (PT) and Medhaversum Gurukulam.')

@section('content')
<section class="max-w-[1200px] mx-auto px-gutter-md md:px-gutter-xl py-section-sm md:py-section">
  <header class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
    <div class="max-w-2xl">
      <p class="font-label text-label-md text-light-secondary uppercase tracking-wider mb-3">Insights &amp; Guides</p>
      <h1 class="font-display text-display-md md:text-display-lg text-light-primary">Gurukulam Blogs</h1>
      <p class="mt-3 font-body text-body-lg text-light-on-surface-variant leading-relaxed">
        Practical articles on concentration, reducing screen time, Blindfold Activities, Yoga Nidra, and holistic child development.
      </p>
    </div>
    <button
      id="toggle-blog-form-btn"
      type="button"
      aria-expanded="{{ $errors->any() || request()->boolean('write') ? 'true' : 'false' }}"
      aria-controls="blog-write-panel"
      class="inline-flex items-center justify-center gap-2 px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors shrink-0"
    >
      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_note</span>
      <span>Write Blog</span>
    </button>
  </header>

  @if(session('blog_success'))
    <div class="mt-6 p-gutter-md rounded-lg bg-light-primary-container/60 border border-light-primary text-light-primary font-body text-body-md">
      {{ session('blog_success') }}
    </div>
  @endif

  <!-- Write Blog Form -->
  <div id="blog-write-panel" @if(!$errors->any() && !request()->boolean('write')) hidden @endif class="mt-8 p-gutter-lg md:p-gutter-xl rounded-xl bg-light-surface-container-low border border-light-outline-variant">
    <div class="flex items-center justify-between gap-4 mb-4">
      <div>
        <h2 class="font-title text-title-lg text-light-primary">Publish New Blog Article</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant">Share parenting tips, Gurukulam updates, or child development guides.</p>
      </div>
      <button id="close-blog-form-btn" type="button" class="text-light-on-surface-variant hover:text-light-primary font-label text-label-md">Close ✕</button>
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

    <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
      @csrf
      <div class="md:col-span-2">
        <label for="blog-title" class="block font-label text-label-md text-light-primary mb-1.5">Article Title *</label>
        <input id="blog-title" name="title" type="text" required maxlength="180" value="{{ old('title') }}" placeholder="e.g. 5 Daily Habits to Improve Your Child's Focus" class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:outline-none focus:border-light-primary">
      </div>

      <div>
        <label for="blog-category" class="block font-label text-label-md text-light-primary mb-1.5">Category *</label>
        <select id="blog-category" name="category" required class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:outline-none focus:border-light-primary">
          @foreach($categories as $category)
            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="blog-author" class="block font-label text-label-md text-light-primary mb-1.5">Author</label>
        <input id="blog-author" name="author" type="text" maxlength="100" value="{{ old('author', 'Dr. Mahesh Sahu (PT)') }}" class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:outline-none focus:border-light-primary">
      </div>

      <div>
        <label for="blog-cover" class="block font-label text-label-md text-light-primary mb-1.5">Cover Image (Optional)</label>
        <input id="blog-cover" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-sm text-light-on-surface">
      </div>

      <div>
        <label for="blog-excerpt" class="block font-label text-label-md text-light-primary mb-1.5">Short Summary *</label>
        <input id="blog-excerpt" name="excerpt" type="text" required maxlength="320" value="{{ old('excerpt') }}" placeholder="1–2 sentence preview shown on the blog card" class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:outline-none focus:border-light-primary">
      </div>

      <div class="md:col-span-2">
        <label for="blog-content" class="block font-label text-label-md text-light-primary mb-1.5">Full Article Content *</label>
        <textarea id="blog-content" name="content" rows="6" required placeholder="Write your full article here..." class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface focus:outline-none focus:border-light-primary">{{ old('content') }}</textarea>
      </div>

      <div class="md:col-span-2 flex justify-end pt-2">
        <button type="submit" class="inline-flex items-center gap-2 px-gutter-xl py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">publish</span>
          <span>Publish Blog</span>
        </button>
      </div>
    </form>
  </div>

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
            @if(!empty($post['uploaded']) && !empty($post['id']))
              <form action="{{ route('blogs.destroy', $post['id']) }}" method="POST" onsubmit="return confirm('Delete this blog article?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1 font-label text-label-sm text-red-700 hover:text-red-900">
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                  <span>Delete</span>
                </button>
              </form>
            @endif
          </div>
        </div>
      </article>
    @endforeach
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('toggle-blog-form-btn');
    const closeBtn = document.getElementById('close-blog-form-btn');
    const panel = document.getElementById('blog-write-panel');

    const setOpen = (open) => {
      if (!panel || !toggleBtn) return;
      panel.hidden = !open;
      toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggleBtn?.addEventListener('click', () => setOpen(panel.hidden));
    closeBtn?.addEventListener('click', () => setOpen(false));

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
