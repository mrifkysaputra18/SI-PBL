<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', config('app.name','Sistem Informasi PBL'))</title>

  <!-- Font Inter (opsional) -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Tailwind (CDN) -->
  <script src="https://unpkg.com/@tailwindcss/browser@4"></script>

  <style>
    html,body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;}
  </style>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

  <!-- Navbar -->
  <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 h-14 flex items-center justify-between">
      <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white grid place-items-center text-sm font-semibold">P</div>
        <span class="font-semibold">{{ config('app.name','Sistem Informasi PBL') }}</span>
      </a>
      <nav class="hidden md:flex items-center gap-6 text-sm">
        <a class="{{ request()->routeIs('dashboard') ? 'font-semibold text-gray-900' : 'text-gray-600 hover:text-gray-900' }}" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="{{ request()->is('groups*') ? 'font-semibold text-gray-900' : 'text-gray-600 hover:text-gray-900' }}" href="{{ route('groups.index') }}">Kelompok</a>
        <a class="{{ request()->is('criteria*') ? 'font-semibold text-gray-900' : 'text-gray-600 hover:text-gray-900' }}" href="{{ route('criteria.index') }}">Kriteria</a>
        <a class="{{ request()->is('scores*') ? 'font-semibold text-gray-900' : 'text-gray-600 hover:text-gray-900' }}" href="{{ route('scores.create') }}">Input Nilai</a>
      </nav>
      <!-- Tombol + Nilai dihapus -->
    </div>
  </header>

  <!-- Konten -->
  <main class="max-w-7xl mx-auto px-6 py-6">
    @if(session('ok'))
      <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-emerald-700">{{ session('ok') }}</div>
    @endif
    @yield('content')
  </main>

  <footer class="border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-6 text-xs text-gray-500">
      © {{ date('Y') }} {{ config('app.name','Sistem Informasi PBL') }}
    </div>
  </footer>
</body>
</html>
