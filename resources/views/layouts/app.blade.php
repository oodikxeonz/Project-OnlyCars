<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'OnlyCars')</title>
  @vite('resources/css/app.css')
  <style>
    /* custom scrollbar */
::-webkit-scrollbar {
  height: 10px; /* tinggi untuk horizontal scroll */
}

::-webkit-scrollbar-track {
  background: #1f2937; /* abu-abu gelap */
  border-radius: 9999px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(to right, #22d3ee, #facc15); /* cyan → yellow */
  border-radius: 9999px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(to right, #06b6d4, #eab308); /* lebih gelap pas hover */
}

</style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-950 to-black text-gray-100 font-sans">

  <!-- Header -->
  <header class="bg-black/60 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-gray-800">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      
      <!-- Logo -->
      <h1 class="text-3xl font-extrabold tracking-tight">
        <span class="bg-gradient-to-r from-cyan-400 to-yellow-400 bg-clip-text text-transparent">Only</span>
        <span class="text-white">Cars</span>
      </h1>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex space-x-8 font-medium">
        <a href="{{ route('home') }}" class="relative group hover:text-cyan-400 transition">
          Home
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-gradient-to-r from-cyan-400 to-yellow-400 transition-all group-hover:w-full"></span>
        </a>
        <a href="{{ route('events.index') }}" class="relative group hover:text-cyan-400 transition">
          Events
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-gradient-to-r from-cyan-400 to-yellow-400 transition-all group-hover:w-full"></span>
        </a>
        <a href="{{ route('gallery.index') }}" class="relative group hover:text-cyan-400 transition">
          Gallery
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-gradient-to-r from-cyan-400 to-yellow-400 transition-all group-hover:w-full"></span>
        </a>
        <a href="{{ route('merchandises.index') }}" class="relative group hover:text-cyan-400 transition">
          Merchandise
          <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-gradient-to-r from-cyan-400 to-yellow-400 transition-all group-hover:w-full"></span>
        </a>
      </nav>

      <!-- Mobile Menu Button -->
      <button id="menu-btn" class="md:hidden text-gray-300 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" 
                d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>

    <!-- Mobile Nav -->
    <div id="mobile-menu" class="hidden md:hidden flex flex-col px-6 pb-4 space-y-3 bg-black/95 backdrop-blur-md shadow-lg border-t border-gray-800">
      <a href="{{ route('home') }}" class="py-2 hover:text-cyan-400 transition">Home</a>
      <a href="{{ route('events.index') }}" class="py-2 hover:text-cyan-400 transition">Events</a>
      <a href="{{ route('gallery.index') }}" class="py-2 hover:text-cyan-400 transition">Gallery</a>
      <a href="{{ route('merchandises.index') }}" class="py-2 hover:text-cyan-400 transition">Merchandise</a>
    </div>
  </header>

  <!-- Main -->
  <main class="container mx-auto px-6 py-10">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bg-gradient-to-r from-cyan-400 to-yellow-400 text-black mt-10">
    <div class="container mx-auto px-6 py-6 flex flex-col md:flex-row justify-between items-center">
      <p class="text-sm">&copy; 2025 OnlyCars. All rights reserved.</p>
      <div class="flex space-x-4 mt-3 md:mt-0 font-semibold">
        <a href="#" class="hover:text-gray-700">Instagram</a>
        <a href="#" class="hover:text-gray-700">Facebook</a>
        <a href="#" class="hover:text-gray-700">Twitter</a>
      </div>
    </div>
  </footer>

  <!-- Script Mobile Toggle -->
  <script>
    document.getElementById('menu-btn').addEventListener('click', function () {
      const menu = document.getElementById('mobile-menu');
      menu.classList.toggle('hidden');
      menu.classList.toggle('animate-slide-down');
    });
  </script>

  <!-- Extra animation -->
  <style>
    @keyframes slideDown {
      0% { opacity: 0; transform: translateY(-10px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    .animate-slide-down {
      animation: slideDown 0.3s ease-out forwards;
    }
  </style>
</body>
</html>
<script>
function scrollEvent(direction) {
    const container = document.getElementById('event-scroll');
    container.scrollBy({ left: direction * 320, behavior: 'smooth' });
}
function scrollMerch(direction) {
    const container = document.getElementById('merch-scroll');
    container.scrollBy({ left: direction * 320, behavior: 'smooth' });
}
</script>

