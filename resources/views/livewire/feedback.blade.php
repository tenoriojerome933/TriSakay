<div class="h-full bg-gray-50 text-white font-sans" x-data="feedbackPage()">
  <div class="min-h-screen bg-gray-50 flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#002244] p-6 flex flex-col shadow-lg fixed top-0 left-0 h-full">
      <h1 class="text-2xl font-bold tracking-wide mb-10 text-[rgb(28,223,160)]">Admin Dashboard</h1>
      <nav class="flex flex-col space-y-4 text-white font-semibold">
        <a href="{{ route('home') }}" class="hover:text-[rgb(28,223,160)] transition">Home</a>
        <a href="{{ route('location') }}" class="hover:text-[rgb(28,223,160)] transition">Location Management</a>
        <a href="{{ route('report') }}" class="hover:text-[rgb(28,223,160)] transition">Report</a>
        <a href="{{ route('feedback') }}" class="hover:text-[rgb(28,223,160)] transition">Feedback</a>
        <a href="{{ route('account') }}" class="hover:text-[rgb(28,223,160)] transition">Account</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto ml-64 bg-gray-50 text-gray-800">
      <h2 class="text-2xl font-bold mb-6">User Feedbacks</h2>

      <!-- Search & Filter -->
      <div class="bg-white p-4 rounded-lg shadow-sm flex flex-wrap gap-4 justify-between items-center mb-6">
        <div class="flex items-center space-x-3">
          <input
            type="text"
            placeholder="Search by name..."
            x-model="search"
            class="border border-gray-300 rounded-md px-3 py-2 text-sm w-64 text-gray-800 placeholder-gray-400 bg-white focus:outline-none focus:ring-2 focus:ring-[#1a6aba]"
          />
          <select
            x-model="filterType"
            class="border border-gray-300 text-gray-800 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1a6aba]"
          >
            <option value="all">All Feedback</option>
            <option value="driver">Drivers</option>
            <option value="passenger">Passengers</option>
          </select>
        </div>

        <!-- ⭐ Star Filter -->
        <div class="flex items-center space-x-1">
          <template x-for="star in 5">
            <svg
              @click="filterRating = (filterRating === star ? 0 : star)"
              xmlns="http://www.w3.org/2000/svg"
              fill="currentColor"
              viewBox="0 0 24 24"
              class="w-6 h-6 cursor-pointer transition"
              :class="filterRating >= star ? 'text-yellow-400' : 'text-gray-300 hover:text-yellow-300'"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1"
                d="M11.48 3.5a.75.75 0 011.04 0l2.36 2.36a.75.75 0 00.53.22h3.34a.75.75 0 01.44 1.35l-2.7 1.97a.75.75 0 00-.27.83l1.03 3.17a.75.75 0 01-1.15.83L12 13.5l-2.96 2.07a.75.75 0 01-1.15-.83l1.03-3.17a.75.75 0 00-.27-.83l-2.7-1.97a.75.75 0 01.44-1.35h3.34a.75.75 0 00.53-.22L11.48 3.5z"
              />
            </svg>
          </template>
          <span class="text-sm text-gray-600 ml-2" x-text="filterRating ? filterRating + '-Star Only' : 'All Ratings'"></span>
        </div>
      </div>

      <!-- Feedback Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-gray-700">
          <thead class="bg-[#002244] text-gray-200 uppercase text-xs font-semibold">
            <tr>
              <th class="px-6 py-3 text-left">#</th>
              <th class="px-6 py-3 text-left">User Type</th>
              <th class="px-6 py-3 text-left">Name</th>
              <th class="px-6 py-3 text-left">Feedback</th>
              <th class="px-6 py-3 text-center">Rating</th>
              <th class="px-6 py-3 text-left">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <template x-for="(item, index) in filteredFeedback()" :key="index">
              <tr class="hover:bg-gray-50 transition cursor-pointer" @click="showDetail(item)">
                <td class="px-6 py-3" x-text="index + 1"></td>
                <td class="px-6 py-3">
                  <span
                    :class="item.type === 'Passenger' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'"
                    class="px-2 py-1 rounded-full text-xs font-semibold"
                    x-text="item.type"
                  ></span>
                </td>
                <td class="px-6 py-3 font-medium" x-text="item.name"></td>
                <td class="px-6 py-3 max-w-sm truncate" x-text="item.feedback"></td>
                <td class="px-6 py-3 text-center text-yellow-400" x-text="item.rating"></td>
                <td class="px-6 py-3 text-gray-500" x-text="item.date"></td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>

      <!-- Feedback Modal -->
      <div class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-show="isModalOpen" x-cloak x-transition>
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg p-6 m-4" @click.away="isModalOpen = false" x-transition>
          <!-- Modal Header -->
          <div class="flex justify-between items-start border-b pb-3 mb-4">
            <h3 class="text-xl font-bold text-gray-900" x-text="modalTitle"></h3>
            <button @click="isModalOpen = false" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Modal Content -->
          <div class="space-y-4 text-gray-700">
            <div>
              <p class="text-sm font-semibold uppercase text-gray-500">User Type</p>
              <span
                :class="modalUserType === 'Passenger' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'"
                class="px-3 py-1 rounded-full text-sm font-semibold"
                x-text="modalUserType"
              ></span>
            </div>
            <div>
              <p class="text-sm font-semibold uppercase text-gray-500">Rating</p>
              <p class="text-xl font-bold text-yellow-500" x-text="modalRating"></p>
            </div>
            <div>
              <p class="text-sm font-semibold uppercase text-gray-500">Full Feedback</p>
              <p class="text-gray-800 whitespace-pre-wrap" x-text="modalFeedback"></p>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="mt-6 pt-4 border-t flex justify-end">
            <button
              @click="isModalOpen = false"
              class="bg-[#002244] text-white hover:bg-[#1a6aba] font-semibold py-2 px-4 rounded-md transition"
            >
              Close
            </button>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Alpine.js Script -->
  <script>
    function feedbackPage() {
      return {
        search: '',
        filterType: 'all',
        filterRating: 0, // ⭐ new filter

        // Modal state
        isModalOpen: false,
        modalTitle: '',
        modalUserType: '',
        modalFeedback: '',
        modalRating: '',

        feedbacks: [
          { type: 'Passenger', name: 'Juan Dela Cruz', feedback: 'The driver was very polite and the ride was smooth!', rating: '★★★★☆', date: 'Oct 6, 2025' },
          { type: 'Driver', name: 'Pedro Santos', feedback: 'Passenger was friendly and paid promptly.', rating: '★★★★★', date: 'Oct 5, 2025' },
          { type: 'Passenger', name: 'Maria Lopez', feedback: 'Driver arrived late but apologized.', rating: '★★★☆☆', date: 'Oct 4, 2025' },
          { type: 'Driver', name: 'Carlos Reyes', feedback: 'Passenger argued about fare.', rating: '★★☆☆☆', date: 'Oct 3, 2025' },
        ],

        filteredFeedback() {
          return this.feedbacks.filter(item => {
            const matchesSearch = item.name.toLowerCase().includes(this.search.toLowerCase());
            const matchesType =
              this.filterType === 'all' ||
              (this.filterType === 'driver' && item.type === 'Driver') ||
              (this.filterType === 'passenger' && item.type === 'Passenger');

            const numericRating = (item.rating.match(/★/g) || []).length;
            const matchesRating = this.filterRating === 0 || numericRating === this.filterRating;

            return matchesSearch && matchesType && matchesRating;
          });
        },

        showDetail(item) {
          this.modalTitle = `Feedback from ${item.name}`;
          this.modalUserType = item.type;
          this.modalFeedback = item.feedback;
          this.modalRating = item.rating;
          this.isModalOpen = true;
        },
      };
    }
  </script>
</div>
