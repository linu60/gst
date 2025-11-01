<section class="bg-gray-200 pt-10 pb-20 px-6 relative overflow-hidden">
  <div class="max-w-7xl mx-auto text-center relative">

    <!-- Heading -->
    <h2 class="relative inline-block text-4xl font-bold tracking-tight text-indigo-800 lg:text-5xl mb-8 pb-2">
      TESTIMONIALS
      <span class="absolute left-1/2 -bottom-1 transform -translate-x-1/2 w-40 h-[2px] bg-blue-600 rounded-full"></span>
    </h2>

    <!-- Alpine.js Testimonial Slider -->
    <div
      x-data="{
        active: 0,
        testimonials: [
          {
            text: 'We would like to express our gratitude for your cooperation and valuable guidance provided to our company in implementing Goods and Service Tax and also in filing the various GST returns in time. A highly committed and talented team of young professionals who are diligent in providing financial services. Excellent services and timely handling of tax-related matters. All my concerns were taken care of.',
            author: 'D.V. POLE PRIVATE LIMITED'
          },
          {
            text: 'We would like to congratulate and say thanks to GST Efiling & Consultancy Services LLP for the support team you have for the customer queries they provide us with the Exceptional service and All my tax-related queries were addressed perfectly. Excellent tax-saving ideas recommended by the team here and we are Fully satisfied and most Recommended.',
            author: 'SRI STUTTHI EXPORTS'
          },
          {
            text: 'You are a very professional firm that offers excellent service in the field of income tax, taxes, companies compliance, and GST. The team is very dedicated to the work they do and Keep up the good work. The services are really fast with affordable prices and full support until the assignment is completed. Quite impressive!',
            author: 'SHREE SAI EXPORTS'
          }
        ],
        interval: null,
        startAutoSlide() {
          this.interval = setInterval(() => {
            this.active = (this.active + 1) % this.testimonials.length
          }, 6000)
        },
        stopAutoSlide() {
          clearInterval(this.interval)
          this.interval = null
        }
      }"
      x-init="startAutoSlide()"
      class="relative max-w-4xl mx-auto"
    >

      <!-- Slides -->
      <template x-for="(item, index) in testimonials" :key="index">
        <div
          x-show="active === index"
          x-transition.opacity
          class="bg-white border-l-4 border-blue-600 rounded-xl shadow-lg p-8 text-left relative"
        >
          <!-- Decorative corners -->
          <div class="absolute -top-2 -left-2 w-4 h-4 bg-blue-700 rounded-tr-lg"></div>
          <div class="absolute -bottom-2 -right-2 w-4 h-4 bg-blue-700 rounded-tl-lg"></div>

          <p class="text-gray-800 leading-relaxed mb-4" x-text="item.text"></p>
          <p class="font-semibold text-blue-700 uppercase tracking-wide" x-text="item.author"></p>
        </div>
      </template>

      <!-- Navigation Buttons -->
      <button
        @click="active = (active - 1 + testimonials.length) % testimonials.length"
        @mouseenter="stopAutoSlide"
        @mouseleave="startAutoSlide"
        aria-label="Previous testimonial"
        class="absolute -left-16 top-1/2 transform -translate-y-1/2 bg-gray-200 hover:bg-gray-300 text-gray-700 p-3 rounded-full shadow-md focus:outline-none focus:ring-2 focus:ring-blue-600"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </button>

      <button
        @click="active = (active + 1) % testimonials.length"
        @mouseenter="stopAutoSlide"
        @mouseleave="startAutoSlide"
        aria-label="Next testimonial"
        class="absolute -right-16 top-1/2 transform -translate-y-1/2 bg-gray-200 hover:bg-gray-300 text-gray-700 p-3 rounded-full shadow-md focus:outline-none focus:ring-2 focus:ring-blue-600"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>

      <!-- Pagination Dots -->
      <div class="flex justify-center mt-6 space-x-2">
        <template x-for="(item, index) in testimonials" :key="index">
          <button
            @click="active = index"
            :aria-label="'Go to testimonial ' + (index + 1)"
            class="w-3 h-3 rounded-full transition-all duration-300"
            :class="active === index ? 'bg-blue-600 w-4 h-4' : 'bg-gray-300'"
          ></button>
        </template>
      </div>
    </div>
  </div>
</section>
