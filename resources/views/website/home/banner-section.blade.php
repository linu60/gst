<div class="relative bg-cover bg-center text-white py-24 px-6 sm:px-10 md:px-16 overflow-hidden min-h-[80vh]"
     style="background-image: url('{{ asset('Images/home/banner_bg.png') }}'); background-size: cover; background-repeat: no-repeat; background-position: center;">

  <!-- Overlay -->
  <div class="absolute inset-0 bg-blue-900/70 -z-10"></div>

  <!-- ✅ Content Wrapper -->
  <div id="main-banner" class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-14 relative z-10">

    <!-- Left Section -->
    <div class="w-full md:w-1/2 space-y-6 text-center md:text-left animate-fadeIn">
      <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight text-white drop-shadow-md">
        Simplify Your Business with
        <span class="text-yellow-400">GST Solutions</span>
      </h1>

      <p class="text-base sm:text-lg font-medium text-blue-100">GST – “One Nation, One Tax”</p>

      <p class="text-sm sm:text-base text-gray-200 leading-relaxed">
        One-stop solution for all your business compliance needs.
        Stay compliant, confident, and stress-free with our professional assistance.
      </p>

      <p class="text-yellow-400 font-bold text-base sm:text-lg italic">
        “Best Services @ Best Prices”
      </p>

      <!-- Contact Block -->
      <div class="flex flex-wrap justify-center md:justify-start items-center gap-3 bg-[#0b2e4e]/90 border border-white/10 backdrop-blur-md px-6 py-4 rounded-2xl w-full sm:w-fit shadow-xl hover:shadow-blue-600/40 transition-all duration-300">
        <div class="bg-yellow-400 rounded-full p-3 shadow-md flex-shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.356 4.068a1 1 0 01-.502 1.21l-2.12 1.06a11.042 11.042 0 005.516 5.516l1.06-2.12a1 1 0 011.21-.502l4.068 1.356a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
          </svg>
        </div>
        <span class="font-semibold text-white text-sm sm:text-base tracking-wide">
          +91 9094 164 811 / +91 9500 085 009 / 044-4500 6000
        </span>
      </div>
    </div>

    <!-- Right Section (Form) -->
  <div class="w-full md:w-1/3 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-2xl overflow-hidden animate-slideUp">
  <div class="bg-gradient-to-r from-yellow-400 via-orange-400 to-yellow-500 text-gray-900 text-center py-3 font-bold text-lg tracking-wide shadow-md rounded-t-2xl">
    For Enquiry
  </div>

  <form wire:submit.prevent="submit" class="p-6 space-y-4">
    <input type="text" placeholder="Your Name" wire:model="name"
      class="w-full bg-white/15 border border-white/30 rounded-md px-3 py-2 text-white placeholder-gray-300 focus:ring-2 focus:ring-yellow-400 outline-none transition">

    @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror

    <input type="text" placeholder="Phone" wire:model="phone"
      class="w-full bg-white/15 border border-white/30 rounded-md px-3 py-2 text-white placeholder-gray-300 focus:ring-2 focus:ring-yellow-400 outline-none transition">

    @error('phone') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror

    <input type="email" placeholder="Your Email" wire:model="email"
      class="w-full bg-white/15 border border-white/30 rounded-md px-3 py-2 text-white placeholder-gray-300 focus:ring-2 focus:ring-yellow-400 outline-none transition">

    @error('email') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror

    <textarea placeholder="Message" rows="4" wire:model="message"
      class="w-full bg-white/15 border border-white/30 rounded-md px-3 py-2 text-white placeholder-gray-300 focus:ring-2 focus:ring-yellow-400 outline-none transition"></textarea>

    @error('message') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror

    <button type="submit"
      class="w-full bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-gray-900 font-semibold py-2 rounded-md shadow-md transition duration-300">
      Send Message
    </button>

    @if (session('success'))
      <div class="text-green-400 text-sm font-semibold mt-2">
        {{ session('success') }}
      </div>
    @endif
  </form>
</div>

  </div>

  <!-- Animations -->
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(25px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-slideUp {
      animation: slideUp 0.9s ease-in-out;
    }
  </style>
</div>
