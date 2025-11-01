<div>
    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg text-center font-medium shadow mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-6 mt-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-bold text-gray-800 mb-2 block">Name <span class="text-red-600">*</span></label>
                <input type="text" wire:model="name"
                    class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                    placeholder="Your Name">
                @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="text-sm font-bold text-gray-800 mb-2 block">Phone <span class="text-red-600">*</span></label>
                <input type="text" wire:model="phone"
                    class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                    placeholder="Phone Number">
                @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-bold text-gray-800 mb-2 block">Email <span class="text-red-600">*</span></label>
            <input type="email" wire:model="email"
                class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                placeholder="Your Email">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="text-sm font-bold text-gray-800 mb-2 block">Message <span class="text-red-600">*</span></label>
            <textarea rows="5" wire:model="message"
                class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"
                placeholder="Write your message here..."></textarea>
            @error('message') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-md shadow-md transition duration-300">
            <i class="fa-solid fa-paper-plane mr-2"></i> Send Message
        </button>
    </form>
</div>
