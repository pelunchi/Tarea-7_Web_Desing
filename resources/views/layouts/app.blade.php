<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Grades')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
  <nav class="bg-white border-b px-6 py-3 flex items-center gap-4">
    <a href="{{ route('subjects.index') }}" class="font-semibold text-indigo-600">
      🎓 Grades
    </a>
  </nav>
  <main class="max-w-4xl mx-auto px-4 py-8">
    @if(session('success'))
      <div class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded">
        {{ session('success') }}
      </div>
    @endif
    @yield('content')
  </main>
</body>
</html>