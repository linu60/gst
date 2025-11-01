<div class="bg-gray-50 text-gray-800">

  <!-- 🌟 HERO HEADER -->
  <section class="text-center py-16 bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-blue-100">
    <h2 class="text-4xl lg:text-5xl font-extrabold text-indigo-900 mb-3">Get in Touch</h2>
    <p class="text-gray-800 max-w-2xl mx-auto text-lg">
      Reach out to us for GST, taxation, and business compliance services. We’re here to help you grow your business effortlessly.
    </p>
  </section>

  <!-- 🗺️ MAP + INFO SIDE BY SIDE -->
  <section class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

    <!-- 📍 MAP -->
    <div class="relative rounded-2xl overflow-hidden shadow-lg border border-blue-100">
      <iframe
        class="w-full h-[450px] border-0"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.151257897772!2d80.26297811430487!3d13.026038117207104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5267c6647d5c4f%3A0x3ece7438e359ed9f!2sGST%20Efiling%20%26%20Consultancy%20Services%20LLP!5e0!3m2!1sen!2sin!4v1631962963761!5m2!1sen!2sin"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>

    <!-- ℹ️ CONTACT INFO CARDS -->
    <div class="grid sm:grid-cols-2 gap-6">

      <!-- Office -->
      <div class="bg-white rounded-2xl shadow-md hover:shadow-blue-200 p-6 text-center border-t-4 border-blue-600 transition transform hover:-translate-y-1">
        <div class="bg-blue-100 text-blue-600 p-4 rounded-full w-fit mx-auto mb-3">
          <i class="fa-solid fa-location-dot text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold mb-1">Our Office</h3>
        <p class="text-gray-600 text-sm leading-relaxed">
          No. 9/3, Raja Complex, 3rd Floor,<br>
          VK Iyer Road, Mandaveli, Chennai – 600 028.<br>
          (Opp. To Mandaveli Bus Terminus)
        </p>
      </div>

      <!-- Email -->
      <div class="bg-white rounded-2xl shadow-md hover:shadow-blue-200 p-6 text-center border-t-4 border-indigo-600 transition transform hover:-translate-y-1">
        <div class="bg-indigo-100 text-indigo-600 p-4 rounded-full w-fit mx-auto mb-3">
          <i class="fa-solid fa-envelope text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold mb-1">Email Us</h3>
        <a href="mailto:vijay@gstefilingca.com" class="text-indigo-600 hover:underline text-sm">
          vijay@gstefilingca.com
        </a>
      </div>

      <!-- Phone -->
      <div class="bg-white rounded-2xl shadow-md hover:shadow-blue-200 p-6 text-center border-t-4 border-blue-600 transition transform hover:-translate-y-1">
        <div class="bg-blue-100 text-blue-600 p-4 rounded-full w-fit mx-auto mb-3">
          <i class="fa-solid fa-phone text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold mb-1">Call Us</h3>
        <p class="text-gray-600 text-sm leading-relaxed">
          9094 164 811 / 9500 085 009 <br> 044-4500 6000
        </p>
      </div>

      <!-- Website -->
      <div class="bg-white rounded-2xl shadow-md hover:shadow-blue-200 p-6 text-center border-t-4 border-indigo-600 transition transform hover:-translate-y-1">
        <div class="bg-indigo-100 text-indigo-600 p-4 rounded-full w-fit mx-auto mb-3">
          <i class="fa-solid fa-globe text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold mb-1">Website</h3>
        <a href="https://www.gstefilingca.com" target="_blank" class="text-indigo-600 hover:underline text-sm">
          www.gstefilingca.com
        </a>
      </div>

    </div>
  </section>

<!-- ✉️ CONTACT FORM SECTION -->
<section class="py-20 bg-gradient-to-r from-blue-50 via-indigo-50 to-blue-50 border-t border-blue-100">

  <div class="max-w-6xl mx-auto bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 md:grid-cols-2">

      <!-- 🏢 Left Side: Company Info -->
      <div class="relative flex flex-col justify-center items-center p-10 bg-gradient-to-b from-white to-blue-100">
        <!-- Logo Box -->
        <div class="bg-white shadow-lg rounded-full p-4 mb-6">
          <img src="{{ asset('Images/home/logo.png') }}" alt="Company Logo" class="w-20 h-20 object-contain">
        </div>

        <!-- Company Name -->
        <h2 class="text-2xl font-bold text-blue-800 tracking-wide mb-2 text-center">
          GST Efiling & ConsultancyServices LLP
        </h2>

        <!-- Divider Line -->
        <div class="w-16 h-1 bg-blue-600 rounded-full mb-6"></div>

        <!-- Tagline -->
        <h3 class="text-lg font-semibold text-blue-700 text-center mb-2">
          Simplify Your Business with GST Solutions
        </h3>

        <p class="italic text-gray-700 mb-4 text-center">
          GST – “One Nation, One Tax”
        </p>

        <p class="text-gray-600 text-sm leading-relaxed text-center max-w-xs">
          One-stop solution for all your business compliance needs.
          Stay compliant, confident, and stress-free with our professional assistance.
        </p>

        <p class="text-blue-700 font-medium text-sm mt-4 text-center">
          “Best Services @ Best Prices”
        </p>
      </div>

      <!-- ✉️ Right Side: Contact Form -->
      <div class="p-8 md:p-10">
        <h3 class="text-2xl font-semibold text-blue-700 mb-6 text-center">Send Us a Message</h3>

        @if (session()->has('success'))
          <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg text-center font-medium shadow">
            {{ session('success') }}
          </div>
        @endif

        <form wire:submit.prevent="submitForm" class="space-y-6 mt-4">

          <!-- Name & Phone -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="text-sm font-bold text-gray-800 mb-2 block">Name</label>
              <input type="text" wire:model="name"
                class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                placeholder="Your Name">
            </div>

            <div>
              <label class="text-sm font-bold text-gray-800 mb-2 block">Phone</label>
              <input type="text" wire:model="phone"
                class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                placeholder="Phone Number">
            </div>
          </div>

          <!-- Email -->
          <div>
            <label class="text-sm font-bold text-gray-800 mb-2 block">Email</label>
            <input type="email" wire:model="email"
              class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
              placeholder="Your Email">
          </div>

          <!-- Message -->
          <div>
            <label class="text-sm font-bold text-gray-800 mb-2 block">Message</label>
            <textarea rows="5" wire:model="message"
              class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"
              placeholder="Write your message here..."></textarea>
          </div>

          <!-- Button -->
          <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-md shadow-md transition duration-300">
            <i class="fa-solid fa-paper-plane mr-2"></i> Send Message
          </button>
        </form>
      </div>
    </div>
  </div>
</section>




</div>

