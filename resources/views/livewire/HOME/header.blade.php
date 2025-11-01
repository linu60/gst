<div>
  <header 
    x-data="{ scrolled: false, showMenu: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })"
    :class="scrolled ? 
      'fixed top-0 left-0 w-full z-50 bg-[#0a3bb0]/95 backdrop-blur-md shadow-lg transition-all duration-300' 
      : 
      'relative bg-gradient-to-r from-[#0a3bb0] via-[#1e3a8a] to-[#3b82f6] transition-all duration-300'"
    class="text-white overflow-hidden">

    <!-- Bottom Glow Bar -->
    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 via-orange-400 to-yellow-500"></div>

    <!-- ✅ Container -->
    <div class="w-full relative z-10">
      <div class="flex justify-between items-center py-3 px-4 sm:px-6 lg:px-12">

        <!-- ✅ Logo + Name -->
        <div class="flex items-center space-x-3">
          <img src="{{ asset('Images/home/logo.png') }}" 
            alt="Logo"
            class="h-12 sm:h-14 md:h-16 w-auto p-1 bg-white rounded-2xl ring-2 ring-yellow-400 shadow-md transition-transform duration-300 hover:scale-105">

          <div class="leading-tight">
            <span class="block font-extrabold text-base sm:text-lg md:text-xl tracking-wide text-white drop-shadow-md">
              GST Efiling & Consultancy
            </span>
            <span class="block font-extrabold text-base sm:text-lg md:text-xl tracking-wide text-white drop-shadow-md">
              Services LLP
            </span>
          </div>
        </div>

        <!-- ✅ Desktop Nav -->
        <nav class="hidden md:flex space-x-6 lg:space-x-8 text-sm lg:text-base font-semibold">
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-yellow-300' : 'text-white/90 hover:text-yellow-300 transition' }}">Home</a>
          <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-yellow-300' : 'text-white/90 hover:text-yellow-300 transition' }}">About Us</a>
          <a href="{{ route('gst') }}" class="{{ request()->routeIs('gst') ? 'text-yellow-300' : 'text-white/90 hover:text-yellow-300 transition' }}">GST</a>
          <a href="{{ route('income-tax') }}" class="{{ request()->routeIs('income-tax') ? 'text-yellow-300' : 'text-white/90 hover:text-yellow-300 transition' }}">Income Tax</a>
          <a href="{{ route('registration.page') }}" class="{{ request()->routeIs('registration.page') ? 'text-yellow-300' : 'text-white/90 hover:text-yellow-300 transition' }}">Registration</a>
          <a href="{{ route('alliedservices.page') }}" class="{{ request()->routeIs('alliedservices.page') ? 'text-yellow-300' : 'text-white/90 hover:text-yellow-300 transition' }}">Allied Services</a>
          <a href="{{ route('contact.page') }}" class="{{ request()->routeIs('contact.page') ? 'text-yellow-300' : 'text-white/90 hover:text-yellow-300 transition' }}">Contact Us</a>
        </nav>

        <!-- ✅ Mobile Menu Button -->
        <button 
          @click="showMenu = !showMenu" 
          class="md:hidden text-white hover:text-yellow-400 transition focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>

    <!-- ✅ Mobile Dropdown Menu -->
    <div 
      x-show="showMenu"
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 -translate-y-4"
      x-transition:enter-end="opacity-100 translate-y-0"
      x-transition:leave="transition ease-in duration-200"
      x-transition:leave-start="opacity-100 translate-y-0"
      x-transition:leave-end="opacity-0 -translate-y-4"
      class="md:hidden bg-[#0a3bb0]/95 backdrop-blur-md border-t border-white/10 text-white shadow-lg">

      <nav class="flex flex-col space-y-3 p-5 text-sm sm:text-base font-medium">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-yellow-300' : 'hover:text-yellow-300 transition' }}">Home</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-yellow-300' : 'hover:text-yellow-300 transition' }}">About Us</a>
        <a href="{{ route('gst') }}" class="{{ request()->routeIs('gst') ? 'text-yellow-300' : 'hover:text-yellow-300 transition' }}">GST</a>
        <a href="{{ route('income-tax') }}" class="{{ request()->routeIs('income-tax') ? 'text-yellow-300' : 'hover:text-yellow-300 transition' }}">Income Tax</a>
        <a href="{{ route('registration.page') }}" class="{{ request()->routeIs('registration.page') ? 'text-yellow-300' : 'hover:text-yellow-300 transition' }}">Registration</a>
        <a href="{{ route('alliedservices.page') }}" class="{{ request()->routeIs('alliedservices.page') ? 'text-yellow-300' : 'hover:text-yellow-300 transition' }}">Allied Services</a>
        <a href="{{ route('contact.page') }}" class="{{ request()->routeIs('contact.page') ? 'text-yellow-300' : 'hover:text-yellow-300 transition' }}">Contact Us</a>
      </nav>
    </div>
  </header>

  <style>
    [x-cloak] { display: none !important; }
  </style>
</div>
