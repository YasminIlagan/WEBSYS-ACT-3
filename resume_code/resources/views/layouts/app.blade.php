<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Resume App' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="bg-gray-50">
<nav class="bg-white shadow-lg">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16">
      <div class="flex items-center">
        <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">ResumeApp</a>
      </div>
      <div class="flex items-center space-x-4">
        @guest
            <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium">Login</a>
            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">Register</a>
        @endguest

        @auth
            <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
            <a href="{{ route('resume.public', auth()->id()) }}" class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium">My Resume</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-gray-700 hover:text-red-600 px-3 py-2 rounded-md text-sm font-medium">Logout</button>
            </form>
        @endauth
      </div>
    </div>
  </div>
</nav>

<main class="min-h-screen">
    @if(isset($header))
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endif
    
    <div class="py-12">
        {{ $slot ?? '' }}
        @yield('content')
    </div>
</main>
</body>
</html>