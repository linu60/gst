@extends('components.layouts.app')

@section('content')
<div class="relative bg-blue-50 overflow-hidden">



<div class="relative bg-stone-100">
  <div class="absolute inset-0">
    <div class="absolute -top-10 left-10 w-60 h-60 bg-amber-200/40 blur-3xl rounded-full"></div>
    <div class="absolute bottom-0 right-10 w-72 h-72 bg-stone-300/40 blur-3xl rounded-full"></div>
  </div>
  <div class="relative z-10 pt-0 pb-0">
<!-- :large_blue_square: Hero Section: Allied Services -->
<section
  class="relative text-white py-28 sm:py-36 text-center bg-cover bg-center bg-no-repeat"
  style="background-image: url('{{ asset('Images/ALlliedServicesHero.jpg') }}');">
  <!-- Overlay for better readability -->
  <div class="absolute inset-0 bg-black/45"></div>
  <!-- Content -->
  <div class="relative max-w-6xl mx-auto px-6">
    <h2 class="text-5xl sm:text-6xl font-extrabold mb-6 leading-tight tracking-tight">
      <span class="text-white">Comprehensive</span><br />
      <span class="text-[#5CC7FF]">Allied</span>
      <span class="text-white">Services</span>
    </h2>
    <p class="text-lg sm:text-xl text-blue-100/95 max-w-3xl mx-auto leading-relaxed font-light">
      Empower your business with our range of allied solutions — from compliance assistance and
      documentation support to strategic business advisory, ensuring smooth and efficient operations.
    </p>
  </div>
</section>
<ul role="list" class="space-y-12 px-4 sm:px-6 lg:px-8 mb-4 max-w-7xl mx-auto py-14 pb-2">
<!-- :blue_book: IEC Registration Section -->
<li class="bg-gray-50 py-20 px-4">
  <div class="max-w-5xl mx-auto">
    <!-- :label: Header -->
    <h2 class="text-3xl sm:text-4xl font-extrabold text-center text-gray-800 mb-4 uppercase">
      IEC Registration (Import Export Code Registration)
    </h2>
    <div class="flex justify-center mb-10">
      <span class="block w-20 h-0.5 bg-blue-600"></span>
    </div>
    <!-- :page_facing_up: Documents Required -->
    <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6 text-center">
      Documents Required For IEC Registration:
    </h3>
    <!-- :jigsaw: A. Basic Details -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8 mb-10">
      <h4 class="text-lg sm:text-xl font-semibold text-blue-700 mb-4">A. Basic Details Required</h4>
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>Name of the company.</li>
        <li>Name of person.</li>
        <li>Phone number.</li>
        <li>Email ID.</li>
        <li>Office address.</li>
        <li>Residential address.</li>
      </ol>
    </div>
    <!-- :receipt: B. Proprietorship IEC -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8 mb-10">
      <h4 class="text-lg sm:text-xl font-semibold text-blue-700 mb-4">
        B. IEC Registration For Proprietorship Business
      </h4>
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>PAN Card of Proprietor.</li>
        <li>Cheque (If the company name is inscribed on cheque) or a letter from bank in specified format for IEC.</li>
        <li>Government fee prescribed by DGFT.</li>
        <li>Aadhaar card of Proprietor.</li>
      </ol>
    </div>
    <!-- :receipt: C. Partnership IEC -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8 mb-10">
      <h4 class="text-lg sm:text-xl font-semibold text-blue-700 mb-4">
        C. Partnership Firm IEC Registration
      </h4>
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>PAN Card of Firm.</li>
        <li>Cheque (If the company name is inscribed on cheque) or a letter from bank in specified format for IEC.</li>
        <li>Government fee prescribed by DGFT.</li>
        <li>Aadhaar card of Partner.</li>
      </ol>
    </div>
    <!-- :receipt: D. Private Limited / LLP IEC -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8">
      <h4 class="text-lg sm:text-xl font-semibold text-blue-700 mb-4">
        D. Private Limited / OPC / LLP IEC Registration
      </h4>
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>PAN Card of Company.</li>
        <li>Cheque (If the company name is inscribed on cheque) or a letter from bank in specified format for IEC.</li>
        <li>Government fee prescribed by DGFT.</li>
        <li>Aadhaar card of Partner.</li>
      </ol>
    </div>
  </div>
</li>
<!-- :receipt: Provident Fund & ESI Section -->
<li class="bg-gray-50 py-20 px-4">
  <div class="max-w-5xl mx-auto space-y-10">
    <!-- :large_blue_square: Provident Fund -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8">
      <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 text-center mb-6 uppercase">
        For Provident Fund
      </h3>
      <!-- Divider -->
      <div class="flex justify-center mb-6">
        <span class="block w-16 h-0.5 bg-blue-600"></span>
      </div>
      <!-- List -->
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>Business Number Allotment Form (may be obtained from PF Office).</li>
        <li>List of minimum 20 employees with their date of joining and rate of salary.</li>
        <li>Memorandum & Articles of Association.</li>
        <li>Certificate of Incorporation / Partnership Deed as applicable.</li>
        <li>Copy of PAN.</li>
        <li>Bank Account.</li>
        <li>Certificate Copy of GST Registration.</li>
        <li>DD / Cheque for one-month advance contribution (optional).</li>
        <li>Copy of any other registration as may be.</li>
      </ol>
    </div>
  </div>
</li>
<li class="bg-gray-50 py-20 px-4">
    <div class="max-w-5xl mx-auto space-y-10">
<!-- :large_blue_square: Employees' State Insurance -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8">
      <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-800 text-center mb-6 uppercase">
        For Employees' State Insurance
      </h3>
      <!-- Divider -->
      <div class="flex justify-center mb-6">
        <span class="block w-16 h-0.5 bg-blue-600"></span>
      </div>
      <!-- List -->
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>Form 01 Employer's Registration (may be obtained from ESI Office).</li>
        <li>List of minimum 10/20 employees with their date of joining and rate of salary.</li>
        <li>Memorandum & Articles of Association.</li>
        <li>Certificate of Incorporation / Partnership Deed as applicable.</li>
        <li>Copy of PAN.</li>
        <li>Bank Account.</li>
        <li>Certificate Copy of VAT Registration.</li>
        <li>DD / Cheque for six-month advance contribution (optional).</li>
        <li>Copy of any other registration as may be.</li>
        <li>Declaration Form of each employee along with their 2 postcard-size photographs (optional).</li>
      </ol>
    </div>
    </div>
</li>
<!-- :receipt: Trademark / TM Registration Section -->
<li class="bg-gray-50 py-20 px-4">
  <div class="max-w-5xl mx-auto">
    <!-- :label: Main Title -->
    <h2 class="text-3xl sm:text-4xl font-extrabold text-center text-gray-800 mb-4 uppercase">
      Documents Required To Apply TradeMark/Trademarks And Fees Are Listed Below
    </h2>
    <div class="flex justify-center mb-10">
      <span class="block w-20 h-0.5 bg-blue-600"></span>
    </div>
    <!-- :large_blue_square: Trademark Symbol Info -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8 mb-10">
      <h4 class="text-lg sm:text-xl font-bold text-blue-700 mb-4 uppercase">
        You can use "TM" symbol on your products or if any upon – after receiving acknowledgement
      </h4>
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>Logo</li>
        <li>Word Mark – Both can apply in one TM application (Composite)</li>
      </ol>
    </div>
    <!-- :large_blue_square: Trademark Documents for Proprietorship -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8">
      <h4 class="text-lg sm:text-xl font-bold text-blue-700 mb-4">
        Documents and Information Required to Apply Trademark — For Proprietorship
      </h4>
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>Logo</li>
        <li>Word Mark (Both or any one can be given)</li>
        <li>PAN Card (Proprietor)</li>
        <li>Email ID</li>
        <li>Date since using the word or logo</li>
        <li>Affidavit</li>
        <li>GST Certificate as evidence</li>
      </ol>
    </div>
  </div>
</li>
<!-- :receipt: Trademark Documents: For Partnership / Pvt Ltd / LLP / OPC / Society -->
<li class="bg-gray-50 py-16 px-4 mb-8">
  <div class="max-w-5xl mx-auto">
    <!-- :large_blue_square: Title -->
    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 text-center mb-4 uppercase">
      Documents and Information Required to Apply Trade Mark —
      <br class="hidden sm:block" />
      For Partnership Firm / Private Limited / LLP / OPC / Society
    </h2>
    <!-- Divider -->
    <div class="flex justify-center mb-10">
      <span class="block w-20 h-0.5 bg-blue-600"></span>
    </div>
    <!-- :jigsaw: Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-8">
      <ol class="list-decimal pl-6 text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <li>Logo</li>
        <li>Word Mark (Both or any one can be given)</li>
        <li>Company / Firm PAN Card (Company)</li>
        <li>Signing Authorization by Partners / Directors</li>
        <li>Date since using the word or logo</li>
        <li>Email ID</li>
        <li>Date since using the word or logo</li>
        <li>GST Certificate as evidence</li>
      </ol>
    </div>
  </div>
</li>
</ul>
  </div>
</div>

@endsection












