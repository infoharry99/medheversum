<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin Dashboard — Medhaversum Gurukulam</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'light-primary': '#0D2252',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#EEF0FF',
            'light-secondary': '#7E5705',
            'light-surface': '#FBF9F5',
            'light-surface-container-low': '#F5F3EF',
            'light-surface-container': '#EFEEEA',
            'light-surface-container-lowest': '#FFFFFF',
            'light-on-surface': '#1B1C1A',
            'light-on-surface-variant': '#45464F',
            'light-outline-variant': '#C5C6D0',
          },
          fontFamily: {
            'display': ['"Fraunces"', '"Noto Sans Devanagari"', 'serif'],
            'title': ['"Plus Jakarta Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
            'mono': ['"JetBrains Mono"', 'monospace'],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    [hidden] { display: none !important; }
    .material-symbols-outlined { font-size: 20px; line-height: 1; vertical-align: middle; }
    #admin-sidebar.is-collapsed { width: 76px; }
    #admin-sidebar.is-collapsed .sidebar-label { display: none; }
    #admin-sidebar.is-collapsed .sidebar-brand-text { display: none; }
  </style>
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body flex flex-col md:flex-row">

  <!-- Collapsible Sidebar -->
  <aside id="admin-sidebar" class="w-full md:w-64 shrink-0 bg-light-primary text-light-on-primary flex flex-col transition-all duration-200">
    <div class="p-4 border-b border-white/10 flex items-center justify-between gap-2">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 overflow-hidden">
        <img src="{{ asset('images/emblem.png') }}" alt="Logo" class="w-9 h-9 rounded-md bg-white p-0.5 object-contain shrink-0">
        <div class="sidebar-brand-text truncate">
          <p class="font-display text-sm font-semibold leading-tight">Medhaversum</p>
          <p class="font-mono text-[10px] text-light-primary-container uppercase">Admin Panel</p>
        </div>
      </a>
      <button id="sidebar-collapse-btn" type="button" title="Collapse / Expand Sidebar" class="hidden md:inline-flex items-center justify-center w-8 h-8 rounded-md hover:bg-white/10 text-light-primary-container">
        <span class="material-symbols-outlined" aria-hidden="true">menu_open</span>
      </button>
      <button id="mobile-sidebar-btn" type="button" class="md:hidden inline-flex items-center justify-center w-8 h-8 rounded-md hover:bg-white/10">
        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
      </button>
    </div>

    <nav id="admin-nav" class="p-3 space-y-1 flex-1 hidden md:block" aria-label="Admin navigation">
      <a href="#analytics" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/10 text-sm font-medium">
        <span class="material-symbols-outlined" aria-hidden="true">analytics</span>
        <span class="sidebar-label">Analytics Overview</span>
      </a>
      <a href="#enquiries" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/10 text-sm font-medium">
        <span class="material-symbols-outlined" aria-hidden="true">contact_mail</span>
        <span class="sidebar-label">Contact Enquiries</span>
      </a>
      <a href="#blogs" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/10 text-sm font-medium">
        <span class="material-symbols-outlined" aria-hidden="true">article</span>
        <span class="sidebar-label">Blogs Manager</span>
      </a>
      <a href="#gallery" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/10 text-sm font-medium">
        <span class="material-symbols-outlined" aria-hidden="true">photo_library</span>
        <span class="sidebar-label">Gallery Manager</span>
      </a>
      <div class="pt-4 mt-4 border-t border-white/10 space-y-1">
        <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/10 text-sm text-light-primary-container">
          <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
          <span class="sidebar-label">View Live Site</span>
        </a>
        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-red-500/20 text-sm text-red-200 text-left">
            <span class="material-symbols-outlined" aria-hidden="true">logout</span>
            <span class="sidebar-label">Sign Out</span>
          </button>
        </form>
      </div>
    </nav>
  </aside>

  <!-- Main Workspace -->
  <div class="flex-1 min-w-0 flex flex-col">
    <header class="bg-light-surface-container-lowest border-b border-light-outline-variant px-6 py-4 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h1 class="font-display text-2xl text-light-primary">Gurukulam Admin Dashboard</h1>
        <p class="text-xs text-light-on-surface-variant">Signed in as {{ session('admin_email', 'admin@medhaversum.in') }}</p>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" id="expand-all-btn" class="px-3.5 py-1.5 rounded-full border border-light-outline-variant text-xs font-semibold text-light-primary hover:bg-light-surface-container-low">Expand All</button>
        <button type="button" id="collapse-all-btn" class="px-3.5 py-1.5 rounded-full border border-light-outline-variant text-xs font-semibold text-light-primary hover:bg-light-surface-container-low">Collapse All</button>
      </div>
    </header>

    <main class="p-6 max-w-[1200px] w-full mx-auto space-y-6">
      @if(session('admin_success'))
        <div class="p-3.5 rounded-xl bg-light-primary-container border border-light-primary/30 text-light-primary text-sm font-medium">
          {{ session('admin_success') }}
        </div>
      @endif

      @if($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
          <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- 1. Analytics Overview -->
      <section id="analytics" class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <button type="button" data-collapse-toggle="panel-analytics" aria-expanded="true" class="w-full px-6 py-4 flex items-center justify-between bg-light-surface-container-low/70 border-b border-light-outline-variant text-left">
          <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">analytics</span>
            <h2 class="font-display text-lg text-light-primary">Analytics &amp; Overview</h2>
          </div>
          <span class="material-symbols-outlined text-light-primary transition-transform" data-chevron>expand_more</span>
        </button>

        <div id="panel-analytics" class="p-6 space-y-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant">
              <p class="font-mono text-xs text-light-secondary uppercase">Total Enquiries</p>
              <p class="mt-1 font-display text-3xl text-light-primary">{{ $stats['enquiries_total'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant">
              <p class="font-mono text-xs text-light-secondary uppercase">Last 7 Days</p>
              <p class="mt-1 font-display text-3xl text-light-primary">{{ $stats['enquiries_week'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant">
              <p class="font-mono text-xs text-light-secondary uppercase">Published Blogs</p>
              <p class="mt-1 font-display text-3xl text-light-primary">{{ $stats['blogs_total'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant">
              <p class="font-mono text-xs text-light-secondary uppercase">Gallery Photos</p>
              <p class="mt-1 font-display text-3xl text-light-primary">{{ $stats['photos_total'] }}</p>
            </div>
          </div>

          <div class="p-4 rounded-xl bg-light-surface border border-light-outline-variant">
            <h3 class="font-title text-sm font-semibold text-light-primary mb-3">Enquiries Breakdown by Program</h3>
            @if($programBreakdown->isEmpty())
              <p class="text-sm text-light-on-surface-variant">No assessment enquiries recorded yet.</p>
            @else
              <div class="space-y-3">
                @php $maxCount = max(1, $programBreakdown->max('count')); @endphp
                @foreach($programBreakdown as $row)
                  <div>
                    <div class="flex justify-between text-xs font-medium mb-1">
                      <span class="text-light-on-surface">{{ $row['program'] }}</span>
                      <span class="font-mono text-light-primary">{{ $row['count'] }}</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-light-surface-container overflow-hidden">
                      <div class="h-full rounded-full bg-light-primary" style="width: {{ round(($row['count'] / $maxCount) * 100) }}%"></div>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      </section>

      <!-- 2. Contact / Assessment Enquiries -->
      <section id="enquiries" class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <button type="button" data-collapse-toggle="panel-enquiries" aria-expanded="true" class="w-full px-6 py-4 flex items-center justify-between bg-light-surface-container-low/70 border-b border-light-outline-variant text-left">
          <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">contact_mail</span>
            <h2 class="font-display text-lg text-light-primary">Contact &amp; Assessment Enquiries ({{ $enquiries->count() }})</h2>
          </div>
          <span class="material-symbols-outlined text-light-primary transition-transform" data-chevron>expand_more</span>
        </button>

        <div id="panel-enquiries" class="p-6 overflow-x-auto">
          @if($enquiries->isEmpty())
            <p class="text-sm text-light-on-surface-variant">No parent enquiries submitted yet.</p>
          @else
            <table class="w-full text-left border-collapse text-sm">
              <thead>
                <tr class="border-b border-light-outline-variant text-xs font-mono text-light-secondary uppercase">
                  <th class="py-2.5 pr-4">Parent Name</th>
                  <th class="py-2.5 pr-4">Child Age</th>
                  <th class="py-2.5 pr-4">Phone / WhatsApp</th>
                  <th class="py-2.5 pr-4">Program</th>
                  <th class="py-2.5 pr-4">Received</th>
                  <th class="py-2.5 text-right">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-light-outline-variant/60">
                @foreach($enquiries as $enquiry)
                  <tr>
                    <td class="py-3 pr-4 font-medium text-light-primary">{{ $enquiry->parent_name }}</td>
                    <td class="py-3 pr-4">{{ $enquiry->child_age }} yrs</td>
                    <td class="py-3 pr-4">
                      <a href="tel:{{ $enquiry->phone }}" class="text-light-primary hover:underline font-mono text-xs">{{ $enquiry->phone }}</a>
                    </td>
                    <td class="py-3 pr-4 text-light-on-surface-variant">{{ $enquiry->program }}</td>
                    <td class="py-3 pr-4 font-mono text-xs text-light-on-surface-variant">{{ $enquiry->created_at?->format('d M Y, h:i A') }}</td>
                    <td class="py-3 text-right">
                      <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" method="POST" onsubmit="return confirm('Delete this enquiry?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-900">Delete</button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          @endif
        </div>
      </section>

      <!-- 3. Blogs Manager -->
      <section id="blogs" class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <button type="button" data-collapse-toggle="panel-blogs" aria-expanded="true" class="w-full px-6 py-4 flex items-center justify-between bg-light-surface-container-low/70 border-b border-light-outline-variant text-left">
          <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">article</span>
            <h2 class="font-display text-lg text-light-primary">Blogs Manager ({{ $blogs->count() }})</h2>
          </div>
          <span class="material-symbols-outlined text-light-primary transition-transform" data-chevron>expand_more</span>
        </button>

        <div id="panel-blogs" class="p-6 space-y-6">
          <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="p-5 rounded-xl bg-light-surface-container-low border border-light-outline-variant grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div class="md:col-span-2">
              <h3 class="font-title text-sm font-semibold text-light-primary">Publish New Blog Article</h3>
            </div>
            <div class="md:col-span-2">
              <label for="admin-blog-title" class="block text-xs font-semibold text-light-primary mb-1">Article Title *</label>
              <input id="admin-blog-title" name="title" type="text" required maxlength="180" value="{{ old('title') }}" class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-white text-sm">
            </div>
            <div>
              <label for="admin-blog-category" class="block text-xs font-semibold text-light-primary mb-1">Category *</label>
              <select id="admin-blog-category" name="category" required class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-white text-sm">
                @foreach($blogCategories as $cat)
                  <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label for="admin-blog-author" class="block text-xs font-semibold text-light-primary mb-1">Author</label>
              <input id="admin-blog-author" name="author" type="text" maxlength="100" value="{{ old('author', 'Dr. Mahesh Sahu (PT)') }}" class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-white text-sm">
            </div>
            <div>
              <label for="admin-blog-cover" class="block text-xs font-semibold text-light-primary mb-1">Cover Image (Optional)</label>
              <input id="admin-blog-cover" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full px-3 py-1.5 rounded-lg border border-light-outline-variant bg-white text-xs">
            </div>
            <div>
              <label for="admin-blog-excerpt" class="block text-xs font-semibold text-light-primary mb-1">Short Summary *</label>
              <input id="admin-blog-excerpt" name="excerpt" type="text" required maxlength="320" value="{{ old('excerpt') }}" class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-white text-sm">
            </div>
            <div class="md:col-span-2">
              <label for="admin-blog-content" class="block text-xs font-semibold text-light-primary mb-1">Full Article Content *</label>
              <textarea id="admin-blog-content" name="content" rows="4" required class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-white text-sm">{{ old('content') }}</textarea>
            </div>
            <div class="md:col-span-2 flex justify-end">
              <button type="submit" class="px-5 py-2.5 rounded-full bg-light-primary text-light-on-primary text-xs font-semibold hover:opacity-95">Publish Blog</button>
            </div>
          </form>

          @if($blogs->isEmpty())
            <p class="text-sm text-light-on-surface-variant">No custom blogs published yet. Default starter articles are shown on the public site until you publish one.</p>
          @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              @foreach($blogs as $blog)
                <div class="p-4 rounded-xl bg-light-surface border border-light-outline-variant flex items-start justify-between gap-4">
                  <div>
                    <span class="font-mono text-[11px] text-light-secondary uppercase">{{ $blog->category }} · {{ $blog->created_at?->format('d M Y') }}</span>
                    <h4 class="font-title text-sm font-semibold text-light-primary mt-1">{{ $blog->title }}</h4>
                    <p class="text-xs text-light-on-surface-variant mt-1 line-clamp-2">{{ $blog->excerpt }}</p>
                    <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="inline-block mt-2 text-xs font-semibold text-light-primary hover:underline">View Live →</a>
                  </div>
                  <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Delete this blog article?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-900">Delete</button>
                  </form>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </section>

      <!-- 4. Gallery Manager -->
      <section id="gallery" class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <button type="button" data-collapse-toggle="panel-gallery" aria-expanded="true" class="w-full px-6 py-4 flex items-center justify-between bg-light-surface-container-low/70 border-b border-light-outline-variant text-left">
          <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">photo_library</span>
            <h2 class="font-display text-lg text-light-primary">Gallery Manager ({{ $photos->count() }})</h2>
          </div>
          <span class="material-symbols-outlined text-light-primary transition-transform" data-chevron>expand_more</span>
        </button>

        <div id="panel-gallery" class="p-6 space-y-6">
          <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="p-5 rounded-xl bg-light-surface-container-low border border-light-outline-variant grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div class="md:col-span-2">
              <h3 class="font-title text-sm font-semibold text-light-primary">Upload New Gallery Photo</h3>
            </div>
            <div>
              <label for="admin-photo-title" class="block text-xs font-semibold text-light-primary mb-1">Photo Title *</label>
              <input id="admin-photo-title" name="title" type="text" required maxlength="160" class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-white text-sm">
            </div>
            <div>
              <label for="admin-photo-category" class="block text-xs font-semibold text-light-primary mb-1">Category *</label>
              <select id="admin-photo-category" name="category" required class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-white text-sm">
                @foreach($galleryCategories as $cat)
                  <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label for="admin-photo-file" class="block text-xs font-semibold text-light-primary mb-1">Photo File (JPG/PNG/WEBP, max 5MB) *</label>
              <input id="admin-photo-file" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required class="w-full px-3 py-1.5 rounded-lg border border-light-outline-variant bg-white text-xs">
            </div>
            <div>
              <label for="admin-photo-caption" class="block text-xs font-semibold text-light-primary mb-1">Caption (Optional)</label>
              <input id="admin-photo-caption" name="caption" type="text" maxlength="300" class="w-full px-3 py-2 rounded-lg border border-light-outline-variant bg-white text-sm">
            </div>
            <div class="md:col-span-2 flex justify-end">
              <button type="submit" class="px-5 py-2.5 rounded-full bg-light-primary text-light-on-primary text-xs font-semibold hover:opacity-95">Upload Photo</button>
            </div>
          </form>

          @if($photos->isEmpty())
            <p class="text-sm text-light-on-surface-variant">No custom photos uploaded yet. Default showcase photos appear on the public gallery until you upload your own.</p>
          @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              @foreach($photos as $photo)
                <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface flex flex-col">
                  <img src="{{ asset($photo->image_path) }}" alt="{{ $photo->title }}" class="w-full aspect-[4/3] object-cover">
                  <div class="p-3 flex-1 flex flex-col justify-between gap-2">
                    <div>
                      <span class="font-mono text-[10px] text-light-secondary uppercase">{{ $photo->category }}</span>
                      <h4 class="font-title text-xs font-semibold text-light-primary mt-0.5">{{ $photo->title }}</h4>
                    </div>
                    <form action="{{ route('admin.gallery.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('Remove this photo?');" class="flex justify-end">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-900">Delete</button>
                    </form>
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </section>
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const sidebar = document.getElementById('admin-sidebar');
      const collapseBtn = document.getElementById('sidebar-collapse-btn');
      const mobileBtn = document.getElementById('mobile-sidebar-btn');
      const nav = document.getElementById('admin-nav');

      collapseBtn?.addEventListener('click', () => {
        sidebar.classList.toggle('is-collapsed');
      });

      mobileBtn?.addEventListener('click', () => {
        nav.classList.toggle('hidden');
      });

      const toggles = document.querySelectorAll('[data-collapse-toggle]');
      const setPanelState = (btn, expand) => {
        const panelId = btn.getAttribute('data-collapse-toggle');
        const panel = document.getElementById(panelId);
        const chevron = btn.querySelector('[data-chevron]');
        if (!panel) return;
        panel.hidden = !expand;
        btn.setAttribute('aria-expanded', expand ? 'true' : 'false');
        if (chevron) chevron.style.transform = expand ? 'rotate(0deg)' : 'rotate(-90deg)';
      };

      toggles.forEach((btn) => {
        btn.addEventListener('click', () => {
          const isExpanded = btn.getAttribute('aria-expanded') === 'true';
          setPanelState(btn, !isExpanded);
        });
      });

      document.getElementById('expand-all-btn')?.addEventListener('click', () => {
        toggles.forEach((btn) => setPanelState(btn, true));
      });

      document.getElementById('collapse-all-btn')?.addEventListener('click', () => {
        toggles.forEach((btn) => setPanelState(btn, false));
      });
    });
  </script>
</body>
</html>
