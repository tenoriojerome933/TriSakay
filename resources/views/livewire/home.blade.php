<?php
use Livewire\Volt\Component;
use Illuminate\Support\Facades\DB;

new class extends Component {
    public $drivers = [];
    
    public function mount()
    {
        $this->drivers = DB::table('drivers')
            ->select('id', 'firstname', 'middlename', 'lastname', 'email', 'phone', 'license_number', 'status', 'date_joined') // Added missing columns: middlename, email, phone
            ->whereNull('date_joined')
            ->whereIn('status', ['pending'])
            ->get();
    }

    public function GoToApprove($driver_id){

        return redirect()->route('admin.driver.view', ['id' => $driver_id]);
    }
};
?>

<body class="h-full bg-[#003366] text-white">
    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-[#002244] p-6 flex flex-col shadow-lg fixed top-0 left-0 h-full">
            <h1 class="text-2xl font-bold tracking-wide mb-10 text-[rgb(28,223,160)]">Admin Dashboard</h1>

            <nav class="flex flex-col space-y-4 text-white">
                <a href="#" class="hover:text-[rgb(28,223,160)] font-semibold transition">JAYPEE</a>
                <a href="{{ route('location') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Location Management</a>
                <a href="{{ route('report') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Report</a>
                <a href="{{ route('feedback') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Feedback</a>
                <a href="{{ route('account') }}" class="hover:text-[rgb(28,223,160)] font-semibold transition">Account</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-10 overflow-y-auto flex justify-center">
            <div class="w-full max-w-4xl space-y-6">
                <header>
                    <h2 class="text-3xl font-bold mb-1 text-[#1cdfa0]">Welcome, Admin</h2>
                    <p class="text-base text-gray-300">Your command center is ready. Choose an action below.</p>
                </header>

                <!-- Driver Table -->
                <div class="overflow-x-auto bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-semibold text-[#003366] mb-3">Applicant Drivers</h3>
                    <table class="min-w-full text-xs border border-gray-200 rounded-lg">
                        <thead class="bg-[#002244] text-white">
                            <tr>
                                <th class="px-2 py-1 text-left">Full Name</th>
                                <th class="px-2 py-1 text-left">Email</th>
                                <th class="px-2 py-1 text-left">License No.</th>
                                <th class="px-2 py-1 text-left">Phone</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse ($drivers as $driver)
                                <tr wire:click="GoToApprove({{ $driver->id }})" 
                                    class="hover:bg-[rgb(28,223,160)]/10 transition cursor-pointer">
                                    <td class="px-2 py-1 font-semibold">
                                        {{ $driver->firstname }} {{ $driver->middlename }} {{ $driver->lastname }}
                                    </td>
                                    <td class="px-2 py-1">{{ $driver->email }}</td>
                                    <td class="px-2 py-1">{{ $driver->license_number }}</td>
                                    <td class="px-2 py-1">{{ $driver->phone }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-2 text-gray-400">No drivers found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Booking Metrics -->
                <div class="bg-white rounded-lg shadow-md p-4 text-black">
                    <h3 class="text-base font-semibold text-[#003366] mb-2">Booking Metrics</h3>
                    <canvas id="bookingChart" height="60"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('bookingChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Bookings',
                    data: [12, 19, 7, 15, 22, 30, 25],
                    backgroundColor: 'rgba(28,223,160,0.8)',
                    borderColor: 'rgb(28,223,160)',
                    borderWidth: 2,
                    borderRadius: 5
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#111' } },
                    y: { ticks: { color: '#111' }, beginAtZero: true }
                }
            }
        });
    </script>
</body>
