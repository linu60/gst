@extends('components.layouts.app')

@section('content')
<div class="relative bg-blue-50 overflow-hidden">

  <!-- 💠 Decorative Background -->
  <div class="absolute inset-0">
    <div class="absolute -top-10 left-10 w-60 h-60 bg-blue-300/30 blur-3xl rounded-full"></div>
    <div class="absolute bottom-0 right-10 w-72 h-72 bg-indigo-200/40 blur-3xl rounded-full"></div>
  </div>

  <!-- 💠 Main Content -->
  <div class="relative z-10">

    <!-- 🟧 Hero Section -->
    <section
      class="relative text-white py-28 sm:py-36 text-center bg-cover bg-center bg-no-repeat"
      style="background-image: url('{{ asset('Images/GST_bannerherosection.jpg') }}');">

      <!-- Overlay -->
      <div class="absolute inset-0 bg-black/45"></div>

      <!-- Hero Text -->
      <div class="relative max-w-6xl mx-auto px-6">
        <h2 class="text-5xl sm:text-6xl font-extrabold mb-6 leading-tight tracking-tight">
          <span class="text-white">Strategic</span><br />
          <span class="text-[#5CC7FF]">GST Compliance </span>
          <span class="text-white">Services</span>
        </h2>

        <p class="text-lg sm:text-xl text-blue-100/95 max-w-3xl mx-auto leading-relaxed font-light">
          Secure seamless GST operations, maximize input tax credit, and ensure complete regulatory adherence
          with our expert chartered consultation.
        </p>
      </div>
    </section>

    <!-- 🟦 Expertise Section -->
    <section class="py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
      <div class="max-w-7xl mx-auto text-center">
        <h2 class="text-sm font-semibold text-blue-600 uppercase tracking-wider mb-1">
          Our Core Expertise
        </h2>
        <h2 class="relative inline-block text-3xl sm:text-4xl font-bold tracking-tight text-indigo-800 lg:text-5xl mb-4 pb-1">
          Structured GST Solutions for Every Entity
          <span class="absolute left-1/2 -bottom-1 transform -translate-x-1/2 w-32 sm:w-40 h-[2px] bg-blue-600 rounded-full"></span>
        </h2>
      </div>
    </section>

    <!-- 🧾 GST Entity Sections -->
    <ul role="list" class="space-y-12 px-4 sm:px-6 lg:px-8 mb-20 max-w-7xl mx-auto">

      <!-- GST for Proprietorship -->
      <li>
        <div x-data="{ openDoc: false, openBiz: false }">
          <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-xl overflow-hidden border border-gray-100 p-6 sm:p-10">
            <div class="flex flex-col lg:flex-row gap-10 items-center">

              <!-- Left -->
              <div class="lg:w-5/12">
                <span class="inline-block mb-4 p-3 bg-blue-600 rounded-full text-white shadow-md">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14c3.866 0 7 1.791 7 4v2H5v-2c0-2.209 3.134-4 7-4z" />
                    <circle cx="12" cy="7" r="4" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
                  GST FOR PROPRIETORSHIP
                </h2>

                <p class="text-gray-700 leading-relaxed mb-6 text-lg text-justify">
              A sole proprietorship is a type of unregistered business entity that is owned, managed and controlled by one person. Sole proprietorships are one of the most common forms of business in India, used by most micro and small businesses operating in the unorganised sectors.
                </p>

                <hr class="border-gray-200 mt-2">
              </div>

              <!-- Right -->
              <div class="lg:w-7/12 space-y-4">
                <!-- Documentation -->
                <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
                  <button
                    @click="openDoc = !openDoc"
                    class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg sm:text-xl hover:bg-blue-100 transition-all duration-300"
                  >
                    <span>📄 Essential Documentation</span>
                    <svg :class="{ 'rotate-180': openDoc }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>

                  <div x-show="openDoc" x-transition class="bg-blue-50/60 border-t border-blue-100">
                    <ol class="list-decimal marker:text-blue-700 pl-8 pr-6 py-4 text-gray-800 space-y-2 text-lg leading-relaxed">
                       <li>Photo of the Proprietor</li>
  <li>Phone Number, Mail ID and Address Proof of the Proprietor</li>
  <li>PAN Card Copy</li>
  <li>EB Card (if Own Place) / Rental Agreement (if Place is Rented)</li>
  <li>Bank Statement / First Page of Passbook / Cancelled Cheque Leaf</li>
  <li>Details of any Existing Registration held (Service Tax Certificate, TIN, etc.)</li>
                    </ol>
                  </div>
                </div>

                <!-- Business Info -->
                <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
                  <button
                    @click="openBiz = !openBiz"
                    class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg sm:text-xl hover:bg-blue-100 transition-all duration-300"
                  >
                    <span>📋 Key Business Information</span>
                    <svg :class="{ 'rotate-180': openBiz }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>

                  <div x-show="openBiz" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal marker:text-blue-700 pl-8 pr-6 py-4 text-gray-800 space-y-2 text-lg leading-relaxed">
  <li>Name of the Business</li>
  <li>Complete Address of the Business</li>
  <li>Date of Commencement of Business</li>
  <li>Nature of Business</li>
  <li>Products Involved / Services Offered</li>
</ol>

                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </li>

      <!-- You can paste your Partnership and Private Limited Company sections below (they are already correct) -->
      {{-- 🟦 GST FOR PARTNERSHIP --}}
      {{-- 🟣 GST FOR PRIVATE LIMITED COMPANY --}}
<li>
  <!-- Alpine.js Component -->
  <div x-data="{ openDoc: false, openBiz: false }">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-xl overflow-hidden border border-gray-100 p-6 sm:p-10">
      <div class="flex flex-col lg:flex-row gap-10 items-center">
        <!-- :small_blue_diamond: Left Section -->
        <div class="lg:w-5/12">
          <!-- Icon -->
          <span class="inline-block mb-4 p-3 bg-blue-600 rounded-full text-white shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="h-6 w-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 11l-6-6-4 4L3 4l4 4-4 4 4 4-4 4 4-4 4 4 6-6" />
            </svg>
          </span>
          <!-- Title -->
          <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
            GST FOR PARTNERSHIP
          </h2>
          <!-- Paragraph -->
          <p class="text-gray-700 leading-relaxed mb-6 text-lg text-justify">
            A partnership is an arrangement where parties, known as partners, agree to cooperate and work together to advance their mutual interests.
            The partners in a partnership may be individuals, businesses, interest-based organizations, schools, governments, or combinations.
          </p>
          <!-- Divider -->
          <hr class="border-gray-200 mt-2">
        </div>
        <!-- :small_blue_diamond: Right Section -->
        <div class="lg:w-7/12 space-y-4">
          <!-- :page_facing_up: Essential Documentation Accordion -->
          <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
            <button
              @click="openDoc = !openDoc"
              class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg sm:text-xl hover:bg-blue-100 transition-all duration-300"
            >
              <span>📄 Essential Documentation</span>
              <svg :class="{ 'rotate-180': openDoc }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div x-show="openDoc" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal marker:text-blue-700 pl-8 pr-6 py-4 text-gray-800 space-y-2 text-lg leading-relaxed">
                <li>Photo of the Partners</li>
                <li>Phone number, Mail ID, and Address proof of each Partner</li>
                <li>PAN Card copy of each Partner</li>
                <li>PAN Card copy of the Firm</li>
                <li>EB Card (if Own Place) / Rental Agreement (if Place is Rented)</li>
                <li>Bank Statement with latest transactions along with address</li>
                <li>Authorization Letter for signing purposes</li>
                <li>Partnership Agreement</li>
                <li>Details of any existing registration held (Service Tax / VAT / others)</li>
              </ol>
            </div>
          </div>
          <!-- :clipboard: Key Business Information Accordion -->
          <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
            <button
              @click="openBiz = !openBiz"
              class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg sm:text-xl hover:bg-blue-100 transition-all duration-300"
            >
              <span>📋 Key Business Information</span>
              <svg :class="{ 'rotate-180': openBiz }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div x-show="openBiz" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal marker:text-blue-700 pl-8 pr-6 py-4 text-gray-800 space-y-2 text-lg leading-relaxed">
                <li>Name of the Business</li>
                <li>Complete Address of the Business</li>
                <li>Nature of the Business</li>
                <li>Goods Involved / Services Offered</li>
                <li>Date of Commencement of Business</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</li>
                <li>
  <div x-data="{ openDoc: false, openBiz: false }">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-xl overflow-hidden border border-gray-100 p-6 sm:p-10">
      <div class="flex flex-col lg:flex-row gap-10 items-center">
        <!-- :large_purple_circle: Left Section -->
        <div class="lg:w-5/12">
          <!-- Icon -->
          <span class="inline-block mb-3 p-3 bg-purple-500 rounded-full text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 10h.01M15 10h.01M9 14h.01M15 14h.01M10 18h4" />
            </svg>
          </span>
          <!-- Title -->
          <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
            GST FOR PRIVATE LIMITED COMPANY
          </h2>
          <!-- Paragraph -->
          <p class="text-gray-700 leading-relaxed mb-6 text-lg text-justify">
            A private limited company is a company which is privately held for small businesses. The liability of the members of a Private Limited Company is limited to the amount of shares respectively held by them. Shares of Private Limited Company cannot be publicly traded.
          </p>
          <hr class="border-gray-200 mt-2">
        </div>
        <!-- :large_blue_circle: Right Section -->
        <div class="lg:w-7/12 space-y-4">
          <!-- :page_facing_up: Essential Documentation Accordion -->
          <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
            <button
              @click="openDoc = !openDoc"
              class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold sm:text-lg hover:bg-blue-100 transition-all duration-300"
            >
              <span>📄 Essential Documentation</span>
              <svg :class="{ 'rotate-180': openDoc }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div x-show="openDoc" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal marker:text-blue-700 pl-8 pr-6 py-4 text-gray-800 space-y-2 text-lg sm:text-xl">
                <li>Photo of the Directors</li>
                <li>Phone number, Mail Id and Address proof of each Director</li>
                <li>DIN of each Director</li>
                <li>PAN card copy of each Director</li>
                <li>PAN Card copy of the Company</li>
                <li>EB card if Own place / Rental Agreement if place is Rented</li>
                <li>Bank Statement with Latest Transactions along with Address</li>
                <li>Authorisation Letter for Signing purpose</li>
                <li>Incorporation Certificate of the Company</li>
                <li>Details of any Existing Registration held (Service Tax / VAT / others)</li>
              </ol>
            </div>
          </div>
          <!-- :clipboard: Key Business Information Accordion -->
          <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
            <button
              @click="openBiz = !openBiz"
              class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold sm:text-lg hover:bg-blue-100 transition-all duration-300"
            >
              <span>📋 Key Business Information</span>
              <svg :class="{ 'rotate-180': openBiz }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div x-show="openBiz" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal marker:text-blue-700 pl-8 pr-6 py-4 text-gray-800 space-y-2 text-lg sm:text-xl">
                <li>Name of the Business</li>
                <li>Complete Address of the Business</li>
                <li>Nature of the Business</li>
                <li>Goods Involved / Services offered</li>
                <li>Date of commencement of Business</li>
                <li>DSC of the Authorised Director</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</li>











    </ul>

    <!-- 📞 CTA Section -->
    <section class="bg-[#ECF2F6] py-10 sm:py-14 text-center px-4 sm:px-6 mt-8">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
        Need Expert GST Assistance?
      </h2>
      <p class="text-gray-700 mb-6 sm:mb-8 text-base sm:text-lg max-w-3xl mx-auto leading-relaxed">
        Let our experienced consultants handle your GST compliance so you can focus on your business.
      </p>
      <a href="{{ route('contact.page') }}"
        class="bg-amber-600 text-white px-8 py-3.5 rounded-full font-semibold shadow-lg hover:bg-amber-700 transition duration-300">
        Contact Our Team
      </a>
    </section>

  </div>
</div>
@endsection
