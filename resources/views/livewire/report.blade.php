<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\DB;

new class extends Component {
    public $drivers;
    public $passengers;

    // Counts
    public $activeDrivers;
    public $suspendedDrivers;
    public $activePassengers;
    public $suspendedPassengers;

    public function mount()
    {
        // === DRIVERS LIST ===
        $this->drivers = DB::table('drivers')
            ->select('id', 'firstname', 'lastname', 'license_number', 'status')
            ->whereIn('status', ['approved', 'active', 'suspended'])
            ->get();

        // === DRIVER COUNTS ===
        $this->activeDrivers = DB::table('drivers')->where('status', 'active')->count();
        $this->suspendedDrivers = DB::table('drivers')->where('status', 'suspended')->count();

        // === PASSENGERS LIST ===
        $this->passengers = DB::table('passengers')
            ->select('id', 'firstname', 'lastname', 'phone', 'status')
            ->get();

        // === PASSENGER COUNTS ===
        $this->activePassengers = DB::table('passengers')->where('status', 'active')->count();
        $this->suspendedPassengers = DB::table('passengers')->where('status', 'suspended')->count();
    }
};
?>

<div x-data="{}" class="min-h-screen bg-gray-50 text-gray-800">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-[#002244] p-6 flex flex-col shadow-lg fixed top-0 left-0 h-full">
        <h1 class="text-2xl font-bold tracking-wide mb-10 text-[rgb(28,223,160)]">Admin Dashboard</h1>

        <nav class="flex flex-col space-y-4 text-white">
            <a href="{{ route('home') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Home</a>
            <a href="{{ route('location') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Location Management</a>
            <a href="{{ route('report') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Report</a>
            <a href="{{ route('feedback') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Feedback</a>
            <a href="{{ route('account') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Account</a>
        </nav>
    </aside>

    <div class="flex-1 ml-64 p-4">
        {{-- HEADER --}}
        <div class="bg-white rounded-xl shadow-md p-4 mb-4">
            <h1 class="text-xl font-bold text-[#002244]">📊 Admin Reports</h1>
            <p class="text-gray-500 text-sm">View and manage accounts and summary data.</p>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-md text-center">
                <h3 class="text-sm font-semibold text-gray-500">Active Drivers</h3>
                <p class="text-2xl font-bold text-green-600">{{ $activeDrivers }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-md text-center">
                <h3 class="text-sm font-semibold text-gray-500">Suspended Drivers</h3>
                <p class="text-2xl font-bold text-red-600">{{ $suspendedDrivers }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-md text-center">
                <h3 class="text-sm font-semibold text-gray-500">Active Passengers</h3>
                <p class="text-2xl font-bold text-green-600">{{ $activePassengers }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-md text-center">
                <h3 class="text-sm font-semibold text-gray-500">Suspended Passengers</h3>
                <p class="text-2xl font-bold text-red-600">{{ $suspendedPassengers }}</p>
            </div>
        </div>

        {{-- MAIN TABLES --}}
        <div class="space-y-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                {{-- DRIVERS TABLE --}}
                <div class="bg-white rounded-xl shadow-md p-4 relative">
                    <h2 class="text-base font-bold text-[#002244] mb-3">Drivers List</h2>
                    <div class="absolute top-4 right-4">
                        <input type="text" placeholder="Search..." 
                               onkeyup="filterTable('allDriversTable', this.value)"
                               class="w-32 border rounded-lg px-2 py-1 focus:ring-1 focus:ring-[rgb(28,223,160)] text-xs">
                    </div>

                    <div class="overflow-x-auto overflow-y-auto max-h-[350px] mt-2">
                        <table id="allDriversTable" class="min-w-full rounded-lg overflow-hidden mt-2 text-xs">
                            <thead class="bg-[#002244] text-white sticky top-0 z-10">
                                <tr>
                                    <th class="px-2 py-1 text-left">#</th>
                                    <th class="px-2 py-1 text-left">Name</th>
                                    <th class="px-2 py-1 text-left">License No.</th>
                                    <th class="px-2 py-1 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 cursor-pointer">
                                @foreach ($drivers as $driver)
                                    <tr data-href="{{ route('admin.driver.profile', ['id' => $driver->id]) }}" class="hover:bg-gray-100 transition">
                                        <td class="px-2 py-1.5">{{ $driver->id }}</td>
                                        <td class="px-2 py-1.5 font-medium">{{ $driver->firstname }} {{ $driver->lastname }}</td>
                                        <td class="px-2 py-1.5">{{ $driver->license_number }}</td>
                                        <td class="px-2 py-1.5">
                                            <span class="px-2 py-1 rounded text-white text-[10px] {{ $driver->status === 'active' ? 'bg-green-500' : ($driver->status === 'suspended' ? 'bg-red-500' : 'bg-gray-400') }}">
                                                {{ ucfirst($driver->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if ($drivers->isEmpty())
                            <p class="text-center text-gray-500 py-4">No driver records found.</p>
                        @endif
                    </div>
                </div>

                {{-- PASSENGERS TABLE --}}
                <div class="bg-white rounded-xl shadow-md p-4 relative">
                    <h2 class="text-base font-bold text-[#002244] mb-3">Passengers List</h2>
                    <div class="absolute top-4 right-4">
                        <input type="text" placeholder="Search..." 
                               onkeyup="filterTable('allPassengersTable', this.value)"
                               class="w-32 border rounded-lg px-2 py-1 focus:ring-1 focus:ring-[rgb(28,223,160)] text-xs">
                    </div>

                    <div class="overflow-x-auto overflow-y-auto max-h-[350px] mt-2">
                        <table id="allPassengersTable" class="min-w-full rounded-lg overflow-hidden mt-2 text-xs">
                            <thead class="bg-[#002244] text-white sticky top-0 z-10">
                                <tr>
                                    <th class="px-2 py-1 text-left">#</th>
                                    <th class="px-2 py-1 text-left">Name</th>
                                    <th class="px-2 py-1 text-left">Contact No.</th>
                                    <th class="px-2 py-1 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 cursor-pointer">
                                @foreach ($passengers as $passenger)
                                    <tr data-href="{{ route('admin.passenger.profile', ['id' => $passenger->id]) }}" class="hover:bg-gray-100 transition">
                                        <td class="px-2 py-1.5">{{ $passenger->id }}</td>
                                        <td class="px-2 py-1.5 font-medium">{{ $passenger->firstname }} {{ $passenger->lastname }}</td>
                                        <td class="px-2 py-1.5">{{ $passenger->phone }}</td>
                                        <td class="px-2 py-1.5">
                                            <span class="px-2 py-1 rounded text-white text-[10px] {{ $passenger->status === 'active' ? 'bg-green-500' : ($passenger->status === 'suspended' ? 'bg-red-500' : 'bg-gray-400') }}">
                                                {{ ucfirst($passenger->status ?: 'N/A') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if ($passengers->isEmpty())
                            <p class="text-center text-gray-500 py-4">No passenger records found.</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- INCOME CHART --}}
            <div class="bg-white rounded-xl shadow-md p-4 mt-6">
                <h2 class="text-lg font-bold text-[rgb(28,223,160)] mb-3">Income Summary (Weekly)</h2>
                <canvas id="incomeChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function filterTable(tableId, value) {
    const filter = value.toLowerCase();
    const table = document.getElementById(tableId);
    if (!table) return;
    const trs = table.getElementsByTagName('tr');
    for (let i = 1; i < trs.length; i++) {
        let tds = trs[i].getElementsByTagName('td');
        let show = false;
        for (let j = 0; j < 3; j++) { 
            if (tds[j].textContent.toLowerCase().includes(filter)) {
                show = true;
                break;
            }
        }
        trs[i].style.display = show ? '' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('tr[data-href]').forEach(row => {
        row.addEventListener('click', () => window.location.href = row.dataset.href);
    });

    const ctx = document.getElementById('incomeChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
                datasets: [{
                    label: 'Income (₱)',
                    data: [2000, 2500, 3000, 2800, 3500, 5000, 4500],
                    borderColor: 'rgb(28,223,160)',
                    backgroundColor: 'rgba(28,223,160,0.2)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { maxTicksLimit: 5 } } }
            }
        });
    }
});
</script>
