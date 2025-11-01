@extends('components.layouts.app')

@section('content')
<div class="relative bg-blue-50 overflow-hidden">
<div class="relative bg-indigo-50">
  <div class="absolute inset-0">
    <div class="absolute -top-10 left-10 w-60 h-60 bg-indigo-400/20 rounded-full"></div>
    <!-- Removed bottom blur -->
  </div>

  <div class="relative z-10">

  <!-- 🟧 Hero Section -->
<section
  class="relative py-24 text-center text-white bg-cover bg-center bg-no-repeat"
  style="background-image: url('{{ asset('Images/Registrationherobanner-min.jpg') }}');">

  <!-- 🔹 Overlay -->
  <div class="absolute inset-0 bg-black/60"></div>

  <!-- 🔹 Content -->
  <div class="relative max-w-6xl mx-auto px-6 z-10">
    <h2 class="text-4xl sm:text-6xl font-extrabold mb-6 tracking-tight drop-shadow-lg">
      Business <span class="text-sky-400">Registration Services</span>
    </h2>

    <p class="text-lg sm:text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed drop-shadow-md">
      Start your business with confidence. We offer complete registration services for
      Proprietorships, Partnerships, LLPs, and Private Limited Companies — handled by
      professionals with precision and compliance.
    </p>
  </div>
</section>

<ul role="list" class="space-y-12 px-4 sm:px-6 lg:px-8 mb-4 max-w-7xl mx-auto py-14 pb-2">

<li>
  <!-- 🧾 FOR PROPRIETORSHIP SECTION -->
  <div class="max-w-5xl mx-auto mb-10">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-xl overflow-hidden border border-gray-100 p-8 sm:p-10">

      <!-- Title -->
      <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800 text-center mb-6 tracking-wide uppercase">
        For Proprietorship
      </h2>

      <!-- Divider -->
      <div class="flex justify-center mb-6">
        <span class="block w-16 h-0.5 bg-blue-600"></span>
      </div>

      <!-- Description -->
      <div class="text-gray-700 text-base sm:text-lg leading-relaxed space-y-4">
        <p>
          <span class="font-semibold text-blue-700">1. Easy to Start -</span>
          Proprietorship needs minimal registration. Therefore, it is one of the easiest forms of business entity to start with minimal formalities.
        </p>

        <p>
          <span class="font-semibold text-blue-700">2. Business Name -</span>
          Since the name of a proprietorship is not registered, a proprietorship can choose to have any name - as long as it does not infringe on a registered trademark.
        </p>

        <p>
          <span class="font-semibold text-blue-700">3. Lower Taxes -</span>
          Proprietorships with less than Rs.3 lakhs of income are not required to pay any income tax, as proprietorships are taxed as the individual owning the business.
        </p>

        <p>
          <span class="font-semibold text-blue-700">4. Easy to Close -</span>
          The proprietor and the proprietorship are one and the same for all legal purposes. Hence, there is no separate formality for winding up or closing a proprietorship.
        </p>
      </div>

    </div>
  </div>
</li>


<!-- Partnership Firm Card (fixed: no duplicate "Documents Needed" heading) -->
<li>
  <div x-data="{ openDocs: false }" class="max-w-5xl mx-auto mb-10">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-2xl overflow-hidden border border-gray-100 p-8 sm:p-10">

      <!-- Title -->
      <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800 text-center mb-6 tracking-wide uppercase">
        For Partnership Firm
      </h2>

      <!-- Divider -->
      <div class="flex justify-center mb-6">
        <span class="block w-16 h-0.5 bg-blue-600"></span>
      </div>

      <!-- Description -->
      <div class="text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <p><span class="font-semibold text-blue-700">1. Easy to Start -</span> A Partnership is easy to form as no cumbersome legal formalities are involved. Its registration is also not essential.</p>
        <p><span class="font-semibold text-blue-700">2. Business Name -</span> Since the name of a Partnership firm is not registered, a Partnership firm can choose to have any name - as long as it does not infringe on a registered trademark.</p>
        <p><span class="font-semibold text-blue-700">3. Annual Filing of ROC NOT Required -</span> A Partnership firm is not required to file its annual accounts with the Registrar each year unlike a Limited Liability Partnership or Company.</p>
        <p><span class="font-semibold text-blue-700">4. Partnership Deed -</span> In a Partnership firm, the partnership deed will determine the ownership of the firm, profit sharing ratio, rights and responsibilities of each of the Partner.</p>
        <p><span class="font-semibold text-blue-700">5. Account -</span> Bank account can be opened in the name of a Partnership firm. To open a bank account, the partnership deed copy and KYC documents of the Partner must be submitted along with any other documents as required by the Bank.</p>
      </div>

      <!-- Accordion -->
      <div class="mt-8 border border-blue-200 rounded-xl overflow-hidden shadow-sm">
        <button
          @click="openDocs = !openDocs"
          class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg hover:bg-blue-100 transition-all duration-300"
        >
          <span>📁 Documents Needed For Partnership Firm</span>
          <svg
            :class="{ 'rotate-180': openDocs }"
            class="h-5 w-5 transform transition-transform duration-300 text-blue-600"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <div x-show="openDocs" x-transition class="bg-blue-50/60 border-t border-blue-100">
          <div class="px-10 py-4 text-gray-800 text-[16px] sm:text-[18px] leading-relaxed tracking-normal font-normal">
            <ol class="list-decimal ml-8 marker:text-blue-700 mt-2 space-y-2">
              <li>Application for partnership registration in Form-1.</li>
              <li>Two color photographs of all partners.</li>
              <li>ID proof of all partners like PAN CARD, AADHAR CARD (UID), PASSPORT, DRIVING LICENCE, ELECTION ID CARD, ETC.</li>
              <li>Current office address proof like valid rent agreement, property document, NOC from the landlord (if rented).</li>
              <li>Five suggested names as well as nature of the business.</li>

              <li>
                Partnership draft deed.
                <ul class="list-disc ml-8 marker:text-gray-600 mt-2 space-y-1">
                  <li>Stamping paper of Rs.1000/- in name to firm.</li>
                  <li>Name of the Authorised signatory.</li>
                  <li>Bank account operation mode - Single/Joint.</li>
                  <li>Share Holding pattern of Partners.</li>
                  <li>Capital amount invested.</li>
                </ul>
              </li>
            </ol>
          </div>
        </div>
      </div>

    </div>
  </div>
</li>



<li>
  <div x-data="{ openDocs: false }" class="max-w-5xl mx-auto mb-10 ">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-2xl overflow-hidden border border-gray-100 p-8 sm:p-10">

      <!-- Title -->
      <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800 text-center mb-6 tracking-wide uppercase">
        For Private Limited Company
      </h2>

      <!-- Divider -->
      <div class="flex justify-center mb-6">
        <span class="block w-16 h-0.5 bg-blue-600"></span>
      </div>

      <!-- Description -->
 <div class="text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
  <p>
    <span class="font-semibold text-blue-700">1. Separate Legal Entity -</span>
    Private Limited Company is a legal entity and a separate judicial person established under the Companies Act. Hence, a company has a range of legal capacities including opening of a bank account, hiring of employees, taking on equity or obtaining licenses and more as an independent corporate entity.
  </p>

  <p>
    <span class="font-semibold text-blue-700">2. Uninterrupted Existence -</span>
    Private Limited Company has 'perpetual succession', meaning uninterrupted existence until it is legally dissolved.
  </p>

  <p>
    <span class="font-semibold text-blue-700">3. Borrowing Capacity -</span>
    Private Limited Companies can raise equity funds in India. Companies can also issue equity shares, preference shares, debentures and accept deposits with RBI permission.
  </p>

  <p>
    <span class="font-semibold text-blue-700">4. Easy Transferability -</span>
    Ownership of a business can be easily transferred in a company by transferring shares. The signing, filing and transfer of share transfer form and share certificates are sufficient to transfer ownership of a company. In a private limited company, the consent of other shareholders may be required to effect share transfers.
  </p>

  <p>
    <span class="font-semibold text-blue-700">5. Owning Property -</span>
    Private Limited Company being an artificial person, can acquire, own, enjoy and alienate property in its name. The property owned by a company could be machinery, building, intangible assets, land, residential property, factory, etc. No shareholder can make a claim upon the property of the company — as long as the company is a going concern.
  </p>
</div>


      <!-- Accordion -->
      <div class="mt-8 border border-blue-200 rounded-xl overflow-hidden shadow-sm">
        <button
          @click="openDocs = !openDocs"
          class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg hover:bg-blue-100 transition-all duration-300"
        >
          <span>📁 Documents Needed For Private Limited</span>
          <svg
            :class="{ 'rotate-180': openDocs }"
            class="h-5 w-5 transform transition-transform duration-300 text-blue-600"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <!-- Accordion Content -->
        <div x-show="openDocs" x-transition class="bg-blue-50/60 border-t border-blue-100">
          <template
            x-for="(section, index) in [
              { title: 'Minimum Requirements for Private Limited', content: ['Name of the Company', 'At least one of the Directors must be an Indian resident', 'Director Identification No. (DIN) has to be obtained by two Directors', 'Digital Signature Certificate of any one of the Directors'] },
              { title: 'Digital Signature Certificate (DSC)', content: ['DSC form duly signed by Director (DSC Form will be provided by us)', 'One colored photograph with signature across the photo (is required)', 'Copy of Passport / Address proof required', 'Copy of PAN (Permanent Account Number)'] },
              { title: 'Proposed Name of the Private Limited Company', content: ['Give at least four options in the order of preference', 'Provide significance or meaning of the proposed name'] },
              { title: 'Registered Office Address', content: ['Address proof', 'Electricity Bill', 'Property Tax paid receipt', 'Rent Agreement (if rented)'] },
              { title: 'Capital Contribution', content: ['Breakdown of the capital contribution is required.'] },
              { title: 'Consent Letters', content: ['Consent letters duly signed by both Directors (format will be provided by us).'] }
            ]"
            :key="index"
          >
            <!-- Sub-section Accordion -->
            <div x-data="{ openSub: false }" class="border-b border-gray-200 bg-white">
              <button
                @click="openSub = !openSub"
                class="w-full flex justify-between items-center px-6 py-3 text-left font-semibold text-blue-700 hover:bg-blue-50 transition-all text-[16px] sm:text-[18px]"
              >
                <span class="flex items-center">
                  <span class="text-blue-700 font-bold mr-2" x-text="(index + 1) + '.'"></span>
                  <span x-text="section.title"></span>
                </span>
                <svg
                  :class="{ 'rotate-180': openSub }"
                  class="h-4 w-4 transform transition-transform duration-300 text-blue-600"
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- Sub-section Content -->
              <div
                x-show="openSub"
                x-transition
                class="px-10 py-4 text-gray-800 text-[16px] sm:text-[18px] leading-relaxed tracking-normal bg-blue-50/60 border-t border-blue-100"
              >
                <ol class="list-decimal ml-8 marker:text-blue-700 space-y-2 font-normal">
                  <template x-for="(item, i) in section.content" :key="i">
                    <li class="pl-2 leading-relaxed" x-text="item"></li>
                  </template>
                </ol>
              </div>
            </div>
          </template>
        </div>
      </div>

    </div>
  </div>
</li>

<!-- llp -->

<li>
  <div x-data="{ openDocs: false }" class="max-w-5xl mx-auto mb-10 ">
    <div class="bg-white shadow-xl hover:shadow-2xl transition-all duration-300 rounded-2xl overflow-hidden border border-gray-100 p-8 sm:p-10">

      <!-- Title -->
      <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800 text-center mb-6 tracking-wide uppercase">
        Limited Liability Partnership
      </h2>

      <!-- Divider -->
      <div class="flex justify-center mb-6">
        <span class="block w-16 h-0.5 bg-blue-600"></span>
      </div>

      <!-- Description -->
      <div class="text-gray-700 text-[16px] sm:text-[18px] leading-relaxed tracking-normal space-y-4 font-normal">
        <p><span class="font-semibold text-blue-700">1. Separate Legal Entity -</span> A LLP is a legal entity and a juristic person established under the Act. Therefore, a LLP has wide legal capacity and can own property and also incur debts. However, the Partners of a LLP have no liability to the creditors of a LLP for the debts of the LLP.</p>

        <p><span class="font-semibold text-blue-700">2. Uninterrupted Existence -</span> A LLP has 'perpetual succession', that is continued or uninterrupted existence until it is legally dissolved. A LLP being a separate legal person, is unaffected by the death or other departure of any Partner. Hence, a LLP continues to be in existence irrespective of the changes in ownership.</p>

        <p><span class="font-semibold text-blue-700">3. Audit NOT Required -</span> A LLP does not require audit if it has less than Rs. 40 lakhs of turnover and less than Rs.25 lakhs of capital contribution. Therefore, LLPs are ideal for startups and small businesses that are just starting their operations and want to have minimal regulatory compliance related formalities.</p>

        <p><span class="font-semibold text-blue-700">4. Easy Transferability -</span> The ownership of a LLP can be easily transferred to another person by inducting them as a Partner of the LLP. LLP is a separate legal entity separate from its Partners, so by changing the Partners, the ownership of the LLP can be changed.</p>

        <p><span class="font-semibold text-blue-700">5. Owning Property -</span> A LLP being an artificial judicial person, can acquire, own, enjoy and sell, property in its name. No Partner can make any claim upon the property of the LLP - so long as the LLP is a going concern.</p>
      </div>

      <!-- Accordion -->
      <div class="mt-8 border border-blue-200 rounded-xl overflow-hidden shadow-sm">
        <button
          @click="openDocs = !openDocs"
          class="w-full flex justify-between items-center bg-blue-50 px-6 py-4 text-blue-700 font-semibold text-lg hover:bg-blue-100 transition-all duration-300"
        >
          <span>📁 Documents Needed For Private Limited</span>
          <svg
            :class="{ 'rotate-180': openDocs }"
            class="h-5 w-5 transform transition-transform duration-300 text-blue-600"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <!-- Accordion Content -->
        <div x-show="openDocs" x-transition class="bg-blue-50/60 border-t border-blue-100">
          <template
            x-for="(section, index) in [
              { title: 'Minimum Requirements for Limited Liability Partnership', content: ['Minimum two Designated Partners (DP)', 'Atleast one of the DP shall be Indian resident', 'Director Identification No.(DIN) has to be obtained by two Designated partners', 'Digital Signature Certificate of any one of the Designated Partners'] },
              { title: 'DIN', content: ['PAN card', 'Current Address proof', 'Date of Birth', 'Two Passport size photograph', 'All documents self attested copies are required', 'Signed Annexure required (Format shall be provided by us)'] },
              { title: 'Digital Signature Certificate (DSC)', content: ['DSC form duly signed by Designated Partners (DSC Form will be provided by us)', 'One colored photograph required and a signature across the photo is required', 'Copy of Passport / address proof required', 'Copy of PAN (Permanent Account Number)'] },
              { title: 'Registered office address', content: ['Address proof', 'Electricity Bill', 'Property Tax paid receipt', 'Rent Agreement (if rented)'] },
              { title: 'Capital Contribution', content: ['Breakdown of the capital contribution is required.'] },
               { title: 'Profit sharing ratio', content: ['Profit sharing ratio among the Designated Partners shall be specified'] },
              { title: 'Consent Letters', content: ['Consent letters duly signed by the both the Designated Partners (format shall be provided by us)'] }
            ]"
            :key="index"
          >
            <!-- Sub-section Accordion -->
            <div x-data="{ openSub: false }" class="border-b border-gray-200 bg-white">
              <button
                @click="openSub = !openSub"
                class="w-full flex justify-between items-center px-6 py-3 text-left font-semibold text-blue-700 hover:bg-blue-50 transition-all text-[16px] sm:text-[18px]"
              >
                <span class="flex items-center">
                  <span class="text-blue-700 font-bold mr-2" x-text="(index + 1) + '.'"></span>
                  <span x-text="section.title"></span>
                </span>
                <svg
                  :class="{ 'rotate-180': openSub }"
                  class="h-4 w-4 transform transition-transform duration-300 text-blue-600"
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- Sub-section Content -->
              <div
                x-show="openSub"
                x-transition
                class="px-10 py-4 text-gray-800 text-[16px] sm:text-[18px] leading-relaxed tracking-normal bg-blue-50/60 border-t border-blue-100"
              >
                <ol class="list-decimal ml-8 marker:text-blue-700 space-y-2 font-normal">
                  <template x-for="(item, i) in section.content" :key="i">
                    <li class="pl-2 leading-relaxed" x-text="item"></li>
                  </template>
                </ol>
              </div>
            </div>
          </template>
        </div>
      </div>

    </div>
  </div>
</li>
  </div>
</div>
@endsection
