<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin Login — Medhaversum Gurukulam</title>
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
            'light-surface-container-lowest': '#FFFFFF',
            'light-on-surface': '#1B1C1A',
            'light-on-surface-variant': '#45464F',
            'light-outline-variant': '#C5C6D0',
          },
          fontFamily: {
            'display': ['"Fraunces"', '"Noto Sans Devanagari"', 'serif'],
            'body': ['"Plus Jakarta Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body flex items-center justify-center p-6">
  <main class="w-full max-w-md rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant shadow-sm p-8">
    <div class="flex items-center gap-3 mb-6">
      <img src="{{ asset('images/emblem.png') }}" alt="Medhaversum Gurukulam logo" class="w-11 h-11 rounded-md object-contain">
      <div>
        <p class="font-display text-xl text-light-primary leading-tight">Medhaversum Gurukulam</p>
        <p class="font-label text-xs text-light-secondary uppercase tracking-wider">Admin Control Panel</p>
      </div>
    </div>

    <h1 class="font-display text-2xl text-light-primary">Sign In</h1>
    <p class="mt-1 text-sm text-light-on-surface-variant">Manage Contact Enquiries, Analytics, Blogs, and Photo Gallery.</p>

    @if($errors->any())
      <div class="mt-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
      @csrf
      <div>
        <label for="email" class="block font-label text-xs font-semibold text-light-primary mb-1.5">Admin Email</label>
        <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" placeholder="admin@medhaversum.in" class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface text-sm focus:outline-none focus:border-light-primary">
      </div>

      <div>
        <label for="password" class="block font-label text-xs font-semibold text-light-primary mb-1.5">Password</label>
        <input id="password" name="password" type="password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-lg border border-light-outline-variant bg-light-surface text-sm focus:outline-none focus:border-light-primary">
      </div>

      <button type="submit" class="w-full py-3 rounded-full bg-light-primary text-light-on-primary font-label text-sm font-semibold hover:opacity-95 transition-opacity">
        Sign In to Dashboard
      </button>
    </form>

    <div class="mt-6 pt-4 border-t border-light-outline-variant/60 text-center">
      <a href="{{ route('home') }}" class="text-xs font-semibold text-light-primary hover:text-light-secondary">← Back to Live Website</a>
    </div>
  </main>
</body>
</html>
