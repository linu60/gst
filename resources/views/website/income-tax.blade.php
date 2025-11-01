@extends('components.layouts.app')

@section('content')
<div class="relative bg-blue-50 overflow-hidden">


<div class="relative bg-green-50 pb-0">
  <!-- Background Blur Elements -->
  <div class="absolute inset-0">
    <div class="absolute -top-10 left-10 w-60 h-60 bg-green-300/30 blur-3xl rounded-full"></div>
    <div class="absolute bottom-0 right-10 w-72 h-72 bg-emerald-200/40 blur-3xl rounded-full"></div>
  </div>

  <!-- Main Content -->
  <div class="relative z-10 pt-0 pb-0">


    <!-- 🟩 Hero Section -->
    <!-- 💼 Income Tax for Individuals & Businesses -->
<section
  class="relative text-white py-28 sm:py-36 text-center bg-cover bg-center bg-no-repeat"
  style="background-image: url('{{ asset('Images/incometaxherosection.jpg') }}');">

  <!-- Transparent overlay for better contrast -->
  <div class="absolute inset-0 bg-emerald-950/60"></div>

  <!-- Content -->
  <div class="relative max-w-5xl mx-auto px-6">
    <h2 class="text-5xl sm:text-6xl font-extrabold mb-6 leading-tight tracking-tight">
      Income Tax for <span class="text-lime-300">Individuals & Businesses</span>
    </h2>

    <p class="text-lg sm:text-xl text-green-100/95 max-w-3xl mx-auto leading-relaxed font-light">
      We provide comprehensive Income Tax services for individuals, professionals, and businesses —
      ensuring compliance, accurate filing, and maximum savings under applicable tax laws.
    </p>
  </div>
</section>




  <div>
    <!-- 📋 Income Tax Expertise -->
    <section class="pt-12 pb-8 px-6 max-w-6xl mx-auto text-center">
  <h2 class="relative inline-block text-4xl font-bold tracking-tight text-indigo-800 lg:text-5xl mb-8 pb-2">
  Our Income Tax Expertise
  <span class="absolute left-1/2 -bottom-1 transform -translate-x-1/2 w-40 h-[2px] bg-blue-600 rounded-full"></span>
</h2>

  <div class="grid md:grid-cols-3 gap-8">
    <div class="p-8 bg-white shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl transition">
      <h3 class="text-xl font-semibold text-green-800 mb-3">Income Tax Filing</h3>
      <p class="text-gray-600">
        Hassle-free ITR filing for individuals, salaried employees, and business owners — ensuring compliance and accuracy.
      </p>
    </div>

    <div class="p-8 bg-white shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl transition">
      <h3 class="text-xl font-semibold text-green-800 mb-3">Tax Planning & Advisory</h3>
      <p class="text-gray-600">
        Our experts help you plan taxes efficiently, identify deductions, and optimize savings legally under IT laws.
      </p>
    </div>

    <div class="p-8 bg-white shadow-lg rounded-2xl border border-gray-100 hover:shadow-2xl transition">
      <h3 class="text-xl font-semibold text-green-800 mb-3">Business Tax Compliance</h3>
      <p class="text-gray-600">
        Comprehensive tax management for proprietorships, partnerships, and private limited companies.
      </p>
    </div>
  </div>
</section>


    <ul role="list" class="space-y-12 px-4 sm:px-6 lg:px-8 mb-4 max-w-7xl mx-auto py-8">
        <li>
  <!-- Incometax for Sole Proprietorship Section -->
  <div x-data="{ openDoc: false, openBiz: false }">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-xl overflow-hidden border border-gray-100 p-6 sm:p-10">
      <div class="flex flex-col lg:flex-row gap-10 items-center">

        <!-- Left Section -->
        <div class="lg:w-5/12">
          <!-- Icon -->
          <span class="inline-block mb-4 p-3 bg-blue-600 rounded-full text-white shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 14c3.866 0 7 1.791 7 4v2H5v-2c0-2.209 3.134-4 7-4z" />
              <circle cx="12" cy="7" r="4" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>

          <!-- Title -->
          <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
            FOR PROPRIETORSHIP
          </h2>

          <!-- Paragraph -->
          <p class="text-gray-700 text-base sm:text-lg leading-relaxed text-justify mb-6">
            A sole proprietorship is a type of unregistered business entity that is owned, managed and controlled by one person.
            Sole proprietorships are one of the most common forms of business in India, used by most micro and small businesses
            operating in the unorganised sectors.
          </p>

          <!-- Divider -->
          <hr class="border-gray-200 mt-2">
        </div>

        <!-- Right Section -->
        <div class="lg:w-7/12 space-y-4">
          <!-- 📄 Essential Documentation Accordion -->
          <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
            <button
              @click="openDoc = !openDoc; openBiz = false"
              class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg sm:text-xl hover:bg-blue-100 transition-all duration-300"
            >
              <span>📄 Essential Documentation</span>
              <svg :class="{ 'rotate-180': openDoc }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div x-show="openDoc" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal pl-8 pr-6 py-4 space-y-2 text-gray-800 text-lg sm:text-xl marker:text-blue-700 leading-relaxed">
                <li>Name of the Business</li>
                <li>Nature of Business</li>
                <li>Bank Statement with IFSC for Filing Period</li>
                <li>Summary of Sales, Purchase and Expenses (If available)</li>
                <li>GST registration if available</li>
                <li>Asset details of Proprietor</li>
                <li>Liabilities if any (loan, etc.)</li>
                <li>Proprietor PAN Card</li>
                <li>Proprietor Aadhar Card</li>
                <li>Stock Opening and Closing (if available)</li>
                <li>Phone number and Mail ID of Proprietor</li>
                <li>LIC, Medi-Insurance, Housing Loan certificate, Education Loan Certificate, Bank Interest on SB, Fixed deposits, Donations etc.</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</li>

<li>
  <!-- Partnership Firms Section -->
  <div x-data="{ openDoc: false, openBiz: false }">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-xl overflow-hidden border border-gray-100 p-6 sm:p-10">
      <div class="flex flex-col lg:flex-row gap-10 items-center">

        <!-- Left Section -->
        <div class="lg:w-5/12">
          <!-- Icon -->
          <span class="inline-block mb-4 p-3 bg-green-600 rounded-full text-white shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M4 10h16M10 21V3h4v18" />
            </svg>
          </span>

          <!-- Title -->
          <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
            FOR PARTNERSHIP FIRMS
          </h2>

          <!-- Paragraph -->
          <p class="text-gray-700 text-base sm:text-lg leading-relaxed text-justify mb-6">
            A partnership is an arrangement where parties, known as partners, agree to cooperate and work together to advance their mutual interests.
            The partners in a partnership may be individuals, businesses, interest-based organizations, schools, governments, or combinations.
          </p>

          <!-- Divider -->
          <hr class="border-gray-200 mt-2">
        </div>

        <!-- Right Section -->
        <div class="lg:w-7/12 space-y-4">

          <!-- 📄 Essential Documentation Accordion -->
          <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
            <button
              @click="openDoc = !openDoc; openBiz = false"
              class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg sm:text-xl hover:bg-blue-100 transition-all duration-300"
            >
              <span>📄 Essential Documentation</span>
              <svg :class="{ 'rotate-180': openDoc }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div x-show="openDoc" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal pl-8 pr-6 py-4 space-y-2 text-gray-800 text-lg sm:text-xl marker:text-blue-700 leading-relaxed">
                <li>Name of the Firm</li>
                <li>Nature of Business</li>
                <li>Partnership Agreement</li>
                <li>Bank Statement with IFSC for Filing Period</li>
                <li>Summary of Sales, Purchase and Expenses (If available)</li>
                <li>GST registration if available</li>
                <li>Asset details of the Firm</li>
                <li>Liabilities if any (loan, etc.)</li>
                <li>Firm PAN Card</li>
                <li>Partners PAN Card</li>
                <li>Partners Aadhar Card</li>
                <li>Partnership Deed</li>
                <li>Phone number and Mail ID</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</li>

        <li>
  <!-- Private Limited - Income Tax Filing Section -->
  <div x-data="{ openDoc: false, openBiz: false }">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-xl overflow-hidden border border-gray-100 p-6 sm:p-10">
      <div class="flex flex-col lg:flex-row gap-10 items-center">

        <!-- Left Section -->
        <div class="lg:w-5/12">
          <!-- Icon -->
          <span class="inline-block mb-4 p-3 bg-purple-500 rounded-full text-white shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 10h.01M15 10h.01M9 14h.01M15 14h.01M10 18h4" />
            </svg>
          </span>

          <!-- Title -->
          <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
            FOR PRIVATE LIMITED - INCOME TAX FILING
          </h2>

          <!-- Description -->
          <p class="text-gray-700 text-base sm:text-lg leading-relaxed text-justify mb-6">
            A private limited company is a company privately held for small businesses. The liability of the members of a Private Limited Company
            is limited to the amount of shares respectively held by them. Shares of a Private Limited Company cannot be publicly traded.
          </p>

          <!-- Divider -->
          <hr class="border-gray-200 mt-2">
        </div>

        <!-- Right Section -->
        <div class="lg:w-7/12 space-y-4">
          <!-- 📄 Essential Documentation Accordion -->
          <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
            <button
              @click="openDoc = !openDoc; openBiz = false"
              class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg sm:text-xl hover:bg-blue-100 transition-all duration-300"
            >
              <span>📄 Essential Documentation</span>
              <svg
                :class="{ 'rotate-180': openDoc }"
                class="h-5 w-5 transform transition-transform duration-300 text-blue-700"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div x-show="openDoc" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal pl-8 pr-6 py-4 space-y-2 text-gray-800 text-lg sm:text-xl leading-relaxed marker:text-blue-700">
                <li>Name of the Company</li>
                <li>Nature of Business</li>
                <li>Incorporation Certificate</li>
                <li>MOA & AOA</li>
                <li>Bank Statement with IFSC for Filing Period</li>
                <li>Summary of Sales, Purchase and Expenses (If available)</li>
                <li>GST registration if available</li>
                <li>Asset details of Company</li>
                <li>Liabilities if any (loan, etc.)</li>
                <li>Company PAN Card</li>
                <li>Directors PAN Card</li>
                <li>DSC of Authorised Person along with PAN</li>
                <li>Phone number and Mail ID</li>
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

        <!-- 🔹 Left Section -->
        <div class="lg:w-5/12">
          <!-- Icon -->
          <span class="inline-block mb-4 p-3 bg-green-600 rounded-full text-white shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <rect x="2" y="6" width="20" height="12" rx="2" ry="2" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 12h.01M6 10h.01M18 10h.01M6 14h.01M18 14h.01" />
            </svg>
          </span>

          <!-- Title -->
          <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
            FOR SALARIED INDIVIDUAL
          </h2>

          <!-- Paragraph -->
          <p class="text-gray-700 leading-relaxed mb-6 text-lg text-justify">
            A sole proprietorship is a type of unregistered business entity that is owned, managed and controlled by one person.
            Sole proprietorships are one of the most common forms of business in India, used by most micro and small businesses operating in the unorganised sectors.
          </p>

          <!-- Divider -->
          <hr class="border-gray-200 mt-2">
        </div>

        <!-- 🔹 Right Section -->
        <div class="lg:w-7/12 space-y-4">

          <!-- 📄 Essential Documentation Accordion -->
          <div class="border border-blue-200 rounded-lg overflow-hidden shadow-sm">
            <button
              @click="openDoc = !openDoc; openBiz = false"
              class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg sm:text-xl hover:bg-blue-100 transition-all duration-300"
            >
              <span>📄 Essential Documentation</span>
              <svg :class="{ 'rotate-180': openDoc }" class="h-5 w-5 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div x-show="openDoc" x-transition class="bg-blue-50/60 border-t border-blue-100">
              <ol class="list-decimal marker:text-blue-700 pl-8 pr-6 py-4 text-gray-800 space-y-2 text-lg leading-relaxed">
                <li>PAN copy</li>
                <li>Form 16 (for the filing period)</li>
                <li>Aadhar card</li>
                <li>Mobile number and Mail ID</li>
                <li>Bank Statement (incl. Credit card statement)</li>
                <li>
                  LIC, Medi-Insurance, Housing Loan Certificate, Education Loan Certificate,
                  Bank Interest on SB, Fixed Deposits, HRA, Donations, etc.
                </li>
              </ol>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</li>


    </ul>


<section class="py-16 px-4 sm:px-6 bg-[#ECF2F6] border-t border-b border-gray-200 mt-10">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 items-center gap-10">

    <!-- Left Text -->
    <div class="text-center lg:text-left">
      <p class="text-sm font-semibold text-[#1E88E5] uppercase tracking-widest mb-2">
        Secure Your Future
      </p>
      <h2 class="text-4xl sm:text-5xl font-extrabold text-[#0D1B2A] mb-4 tracking-tight">
        Ready for Effortless GST Management?
      </h2>
      <p class="text-lg text-[#4A6FA5] leading-relaxed max-w-lg lg:max-w-none mx-auto">
        Let our experts handle the complexity. Focus on growth while we ensure 100% accuracy and compliance.
      </p>
    </div>

    <!-- Right Button -->
    <div class="flex justify-center lg:justify-end">
      <a href="{{ route('contact.page') }}"
        class="bg-[#00A651] text-white px-12 py-4 rounded-full font-bold uppercase tracking-wider shadow-2xl hover:bg-[#00924a] transition duration-300 transform hover:-translate-y-0.5">
        Consult Our Experts Today
      </a>
    </div>

  </div>
</section>


    </div>
</div>
</div>
</div>
@endsection
