<footer class="bg-[#0a3bb0] text-white py-10">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10 items-start">

    <!-- 🏢 Left: Company Info -->
    <div class="space-y-4 text-center md:text-left">
      <img
        src="{{ asset('Images/home/logo.png') }}"
        alt="Logo"
        class="h-16 w-auto p-1 bg-white rounded-2xl ring-2 ring-yellow-400 shadow-md transition-transform duration-300 hover:scale-105">

      <h2 class="text-xl font-semibold">GST Efiling & Consultancy Services LLP</h2>
      <p class="text-md text-gray-200 leading-relaxed">
        A trusted partner for your GST and business compliance needs.
        Simplifying tax filing with expert guidance and reliable support.
      </p>
      <p class="italic text-yellow-300 text-md">“BEST SERVICES @ BEST PRICES”</p>
    </div>

    <!-- 📍 Center: Map -->
    <div class="w-full flex justify-center">
      <div class="rounded-2xl overflow-hidden shadow-lg w-full max-w-md">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.151257897772!2d80.26297811430487!3d13.026038117207104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5267c6647d5c4f%3A0x3ece7438e359ed9f!2sGST%20Efiling%20%26%20Consultancy%20Services%20LLP!5e0!3m2!1sen!2sin!4v1631962963761!5m2!1sen!2sin"
          width="100%"
          height="350"
          style="border:0;"
          allowfullscreen
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>

    <!-- 📬 Right: Office Address + Sitemap -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-md">
      <div>
        <h3 class="text-lg font-semibold mb-2">Office Address</h3>
        <p>No. 9/3, Raja Complex, 3rd Floor,<br>VK Iyer Road, Mandaveli, Chennai - 600 028</p>
        <p class="mt-2">
          <span class="font-semibold">Phone:</span><br>
          <span>+91 9094 164 811</span><br>
          <span>+91 9500 085 009</span><br>
          <span>044-4500 6000</span>
        </p>
        <p>
          <span class="font-semibold">Email:</span>
          <a href="mailto:vijay@gstefilingca.com" class="underline text-yellow-300">vijay@gstefilingca.com</a>
        </p>
      </div>

      <!-- Sitemap -->
      <div>
        <h3 class="text-lg font-semibold mb-2">Sitemap</h3>
        <ul class="space-y-1 text-gray-300">
          <li><a href="{{ route('home') }}" class="hover:text-yellow-300 transition">Home</a></li>
          <li><a href="{{ route('about') }}" class="hover:text-yellow-300 transition">About Us</a></li>
          <li><a href="{{ route('gst') }}" class="hover:text-yellow-300 transition">GST</a></li>
          <li><a href="{{ route('income-tax') }}" class="hover:text-yellow-300 transition">Income Tax</a></li>
          <li><a href="{{ route('allied-services') }}" class="hover:text-yellow-300 transition">Allied Services</a></li>
          <li><a href="{{ route('registration.page') }}" class="hover:text-yellow-300 transition">Registration</a></li>
          <li><a href="{{ route('contact.page') }}" class="hover:text-yellow-300 transition">Contact Us</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- 🔸 Bottom Bar -->
  <div class="border-t border-white/20 mt-10 pt-4 text-center text-md text-gray-200">
    © Copyright <span class="font-semibold text-white">8Queens</span>. All Rights Reserved
  </div>
</footer>
