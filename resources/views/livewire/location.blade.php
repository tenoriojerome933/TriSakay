<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

new class extends Component {
    public $locations;
    public $routes;
    public $landmarks;

    public $selectedBarangay = null;

    public $barangay;
    public $town;
    public $province;
    public $isAddingLocation = false;

    public $to_id;
    public $fare;
    public $estimated_TripDuration;
    public $distance;
    public $isAddingRoute = false;

    public $landmark_name;
    public $latitude;
    public $longitude;
    public $isAddingLandmark = false;

    public $activeTab = 'routes';

    // Livewire properties to hold the search state (synced with Alpine)
    public $searchLocation = '';
    public $searchRoute = '';
    public $searchLandmark = '';

    public function mount()
    {
        $this->locations = DB::connection('mysql')
            ->table('location')
            ->select('id', 'barangay', 'town', 'province')
            ->get();
    }

    public function toggleAddLocation()
    {
        $this->isAddingLocation = !$this->isAddingLocation;
        if (!$this->isAddingLocation) {
            $this->reset(['barangay', 'town', 'province']);
        }
    }

    public function toggleAddRoute()
    {
        $this->isAddingRoute = !$this->isAddingRoute;
        if (!$this->isAddingRoute) {
            $this->reset(['to_id', 'fare', 'estimated_TripDuration', 'distance']);
        }
    }

    public function toggleAddLandmark()
    {
        $this->isAddingLandmark = !$this->isAddingLandmark;
        if (!$this->isAddingLandmark) {
            $this->reset(['landmark_name', 'latitude', 'longitude']);
        }
    }

    public function selectBarangay($location)
    {
        $location = (object) $location;

        if (!isset($location->id)) {
            session()->flash('error', 'Invalid location data.');
            return;
        }

        $this->selectedBarangay = $location;
        $this->isAddingRoute = false;
        $this->isAddingLandmark = false;

        $this->routes = DB::table('pricing')
            ->join('location', 'pricing.to_id', '=', 'location.id')
            ->where('pricing.from_id', $this->selectedBarangay->id)
            ->select('pricing.*', 'location.barangay as to_barangay')
            ->get();

        $this->landmarks = DB::table('landmark')
            ->where('location_id', $this->selectedBarangay->id)
            ->get();
    }

    private function afterSave()
    {
        $this->locations = DB::connection('mysql')
            ->table('location')
            ->select('id', 'barangay', 'town', 'province')
            ->get();

        $this->isAddingLocation = false;
    }

    public function saveLocation()
    {
        $this->validate([
            'barangay' => 'required|string|max:255',
            'town' => 'required|string|max:255',
            'province' => 'required|string|max:255',
        ]);

        DB::connection('mysql')->insert(
            'INSERT INTO location (barangay, town, province) VALUES (?, ?, ?)',
            [$this->barangay, $this->town, $this->province]
        );

        $this->reset(['barangay', 'town', 'province']);
        $this->afterSave();
    }

    public function saveRoute()
    {
        if (!$this->selectedBarangay) {
            session()->flash('error', 'Please select a starting location first.');
            return;
        }

        $this->validate([
            'to_id' => [
                'required',
                'integer',
                'exists:location,id',
                Rule::notIn([$this->selectedBarangay->id]),
            ],
            'fare' => 'required|numeric|min:0',
            'estimated_TripDuration' => 'required|string|max:255',
            'distance' => 'required|numeric|min:0',
        ]);

        DB::table('pricing')->insert([
            'from_id' => $this->selectedBarangay->id,
            'to_id' => $this->to_id,
            'fare' => $this->fare,
            'estimated_TripDuration' => $this->estimated_TripDuration,
            'distance' => $this->distance,
        ]);

        session()->flash('success', 'Route added successfully!');

        $this->routes = DB::table('pricing')
            ->join('location', 'pricing.to_id', '=', 'location.id')
            ->where('pricing.from_id', $this->selectedBarangay->id)
            ->select('pricing.*', 'location.barangay as to_barangay')
            ->get();

        $this->reset(['to_id', 'fare', 'estimated_TripDuration', 'distance']);
        $this->isAddingRoute = false;
    }

    public function saveLandmark()
    {
        if (!$this->selectedBarangay || !property_exists($this->selectedBarangay, 'id')) {
            session()->flash('error', 'Please select a valid location first.');
            return;
        }

        $locationId = $this->selectedBarangay->id;

        $this->validate([
            'landmark_name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        DB::connection('mysql')->insert(
            'INSERT INTO landmark (location_id, place, latitude, longitude) VALUES (?, ?, ?, ?)',
            [$locationId, $this->landmark_name, $this->latitude, $this->longitude]
        );

        session()->flash('success', 'Landmark added successfully!');

        $this->landmarks = DB::table('landmark')
            ->where('location_id', $this->selectedBarangay->id)
            ->get();

        $this->reset(['landmark_name', 'latitude', 'longitude']);
        $this->isAddingLandmark = false;
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->isAddingRoute = false;
        $this->isAddingLandmark = false;
    }
};

?>

<div class="h-full min-h-screen flex text-gray-800"
    x-data="{
        // Sync search models with Livewire properties
        searchLocation: @entangle('searchLocation'),
        searchRoute: @entangle('searchRoute'),
        searchLandmark: @entangle('searchLandmark'),

        // Client-side filtering functions
        filterLocation(loc) {
            if (!this.searchLocation) return true;
            const search = this.searchLocation.toLowerCase();
            return loc.barangay.toLowerCase().includes(search) ||
                   loc.town.toLowerCase().includes(search) ||
                   loc.province.toLowerCase().includes(search);
        },
        filterRoute(route) {
            if (!this.searchRoute) return true;
            const search = this.searchRoute.toLowerCase();
            return route.to_barangay.toLowerCase().includes(search) ||
                   String(route.fare).includes(search) ||
                   route.estimated_TripDuration.toLowerCase().includes(search) ||
                   String(route.distance).includes(search);
        },
        filterLandmark(landmark) {
            if (!this.searchLandmark) return true;
            const search = this.searchLandmark.toLowerCase();
            return landmark.place.toLowerCase().includes(search) ||
                   String(landmark.latitude).includes(search) ||
                   String(landmark.longitude).includes(search);
        }
    }"
>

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

    <main class="flex-1 ml-64 p-6">

        <section class="bg-white rounded-xl shadow-md p-6 mb-6 border-l-4 border-[rgb(28,223,160)]">
            <h1 class="text-2xl font-extrabold text-[#002244]">Location Management</h1>
            <p class="text-gray-500 text-xs">Manage locations, routes, and landmarks.</p>
        </section>

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        @if (session()->has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 text-sm" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-md p-5 border border-gray-100">

                <div class="flex justify-between mb-3">
                    <h2 class="font-bold text-[#002244]">Locations</h2>
                </div>
                <div class="flex justify-between mb-3">
                    <input type="text" x-model="searchLocation" placeholder="Search locations..."
                            class="w-60 border-gray-300 rounded-md py-1.5 px-3 text-sm focus:ring-[rgb(28,223,160)] focus:border-[rgb(28,223,160)]"
                        >
                    <button wire:click="toggleAddLocation"
                        class="bg-[rgb(28,223,160)] text-white text-xs px-3 py-1.5 rounded-md hover:bg-[rgb(28,223,160)]/80">
                        {{ $isAddingLocation ? '— Cancel' : '+ Add Location' }}
                    </button>
                </div>

                <div @class(['mb-4 bg-gray-50 p-4 rounded-lg border border-gray-200', 'hidden' => !$isAddingLocation])>
                    <form wire:submit.prevent="saveLocation" class="space-y-2 text-xs">
                        <div>
                            <label class="font-semibold">Barangay</label>
                            <input wire:model="barangay" type="text"
                                class="w-full border-gray-300 rounded-md py-1.5 px-2">
                        </div>
                        <div>
                            <label class="font-semibold">Town</label>
                            <input wire:model="town" type="text"
                                class="w-full border-gray-300 rounded-md py-1.5 px-2">
                        </div>
                        <div>
                            <label class="font-semibold">Province</label>
                            <input wire:model="province" type="text"
                                class="w-full border-gray-300 rounded-md py-1.5 px-2">
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" wire:click="toggleAddLocation"
                                class="text-gray-600 hover:bg-gray-200 rounded-md px-3 py-1.5">Cancel</button>
                            <button type="submit"
                                class="bg-[rgb(28,223,160)] text-white px-3 py-1.5 rounded-md">Save</button>
                        </div>
                    </form>
                </div>

                <div class="overflow-y-auto border border-gray-200 rounded-lg max-h-80">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-[11px] **sticky top-0**">
                            <tr>
                                <th class="px-3 py-2 text-left bg-gray-50">Barangay</th>
                                <th class="px-3 py-2 text-left bg-gray-50">Town</th>
                                <th class="px-3 py-2 text-left bg-gray-50">Province</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($locations as $loc)
                                <tr x-show="filterLocation({{ json_encode($loc) }})"
                                    wire:click="selectBarangay({{ json_encode($loc) }})"
                                    class="cursor-pointer hover:bg-gray-100 {{ $selectedBarangay && $selectedBarangay->id === $loc->id ? 'bg-[rgb(28,223,160)]/10' : '' }}">
                                    <td class="px-3 py-2 font-semibold text-[#002244]">{{ $loc->barangay }}</td>
                                    <td class="px-3 py-2">{{ $loc->town }}</td>
                                    <td class="px-3 py-2">{{ $loc->province }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-5">
                @if ($selectedBarangay)
                    <h1 class="font-bold text-[#002244] mb-4">
                        Barangay {{ optional($selectedBarangay)->barangay }}
                    </h1>

                    <div class="border-b border-gray-200 mb-4">
                        <nav class="-mb-px flex space-x-4" aria-label="Tabs">
                            <button wire:click="switchTab('routes')"
                                class="py-2 px-3 text-sm font-medium leading-5 border-b-2 transition-colors duration-200 {{ $activeTab === 'routes' ? 'text-[rgb(28,223,160)] border-[rgb(28,223,160)]' : 'text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300' }}">
                                Routes
                            </button>
                            <button wire:click="switchTab('landmarks')"
                                class="py-2 px-3 text-sm font-medium leading-5 border-b-2 transition-colors duration-200 {{ $activeTab === 'landmarks' ? 'text-[rgb(28,223,160)] border-[rgb(28,223,160)]' : 'text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300' }}">
                                Landmarks
                            </button>
                        </nav>
                    </div>

                    <div @class(['hidden' => $activeTab !== 'routes'])>
                        <div class="flex justify-between items-center mb-3">
                            <input type="text" x-model="searchRoute" placeholder="Search routes..."
                                class="w-60 border-gray-300 rounded-md py-1.5 px-3 text-sm focus:ring-[rgb(28,223,160)] focus:border-[rgb(28,223,160)]"
                            >
                            <button wire:click="toggleAddRoute"
                                class="bg-[rgb(28,223,160)] text-white text-xs px-3 py-1.5 rounded-md hover:bg-[rgb(28,223,160)]/80">
                                {{ $isAddingRoute ? '— Cancel' : '+ Add Route' }}
                            </button>
                        </div>

                        <div @class(['border border-gray-200 rounded-lg p-3 bg-gray-50 mb-4', 'hidden' => !$isAddingRoute])>
                            <form wire:submit.prevent="saveRoute" class="space-y-2 text-xs">
                                <div>
                                    <label class="font-semibold text-gray-600">To Barangay</label>
                                    <select wire:model="to_id"
                                        class="w-full border-gray-300 rounded-md py-1.5 px-2">
                                        <option value="">Select</option>
                                        @foreach ($locations as $loc)
                                            @if (optional($selectedBarangay)->id !== $loc->id)
                                                <option value="{{ $loc->id }}">{{ $loc->barangay }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="font-semibold text-gray-600">Fare</label>
                                    <input wire:model="fare" type="number" step="0.01"
                                        class="w-full border-gray-300 rounded-md py-1.5 px-2">
                                </div>
                                <div>
                                    <label class="font-semibold text-gray-600">Estimated Duration</label>
                                    <input wire:model="estimated_TripDuration" type="text"
                                        class="w-full border-gray-300 rounded-md py-1.5 px-2">
                                </div>
                                <div>
                                    <label class="font-semibold text-gray-600">Distance (km)</label>
                                    <input wire:model="distance" type="number" step="0.01"
                                        class="w-full border-gray-300 rounded-md py-1.5 px-2">
                                </div>
                                <div class="flex justify-end gap-2 pt-2">
                                    <button type="button" wire:click="toggleAddRoute"
                                        class="text-gray-600 hover:bg-gray-200 rounded-md px-3 py-1.5">Cancel</button>
                                    <button type="submit"
                                        class="bg-[rgb(28,223,160)] text-white px-3 py-1.5 rounded-md hover:bg-[rgb(28,223,160)]/80">
                                        Save Route
                                    </button>
                                </div>
                            </form>
                        </div>

                        @if ($routes && $routes->count() > 0)
                            <div class="overflow-y-auto border border-gray-200 rounded-lg max-h-80">
                                <table class="min-w-full divide-y divide-gray-200 text-xs">
                                    <thead class="bg-gray-50 text-gray-600 uppercase text-[11px] **sticky top-0**">
                                        <tr>
                                            <th class="px-3 py-2 text-left bg-gray-50">To Barangay</th>
                                            <th class="px-3 py-2 text-left bg-gray-50">Fare</th>
                                            <th class="px-3 py-2 text-left bg-gray-50">Duration</th>
                                            <th class="px-3 py-2 text-left bg-gray-50">Distance (km)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($routes as $route)
                                            <tr x-show="filterRoute({{ json_encode($route) }})" class="hover:bg-gray-50">
                                                <td class="px-3 py-2 font-semibold text-[#002244]">
                                                    {{ $route->to_barangay }}
                                                </td>
                                                <td class="px-3 py-2">{{ $route->fare }}</td>
                                                <td class="px-3 py-2">{{ $route->estimated_TripDuration }}</td>
                                                <td class="px-3 py-2">{{ $route->distance }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-500 text-xs italic">No routes found for this barangay.</p>
                        @endif
                    </div>

                    <div @class(['hidden' => $activeTab !== 'landmarks'])>
                        <div class="flex justify-between items-center mb-3">
                            <input type="text" x-model="searchLandmark" placeholder="Search landmarks..."
                                class="w-60 border-gray-300 rounded-md py-1.5 px-3 text-sm focus:ring-[rgb(28,223,160)] focus:border-[rgb(28,223,160)]"
                            >
                            <button wire:click="toggleAddLandmark"
                                class="bg-[rgb(28,223,160)] text-white text-xs px-3 py-1.5 rounded-md hover:bg-[rgb(28,223,160)]/80">
                                {{ $isAddingLandmark ? '— Cancel' : '+ Add Landmark' }}
                            </button>
                        </div>

                        <div @class(['border border-gray-200 rounded-lg p-3 bg-gray-50 mb-4', 'hidden' => !$isAddingLandmark])>
                            <form wire:submit.prevent="saveLandmark" class="space-y-2 text-xs">
                                <div>
                                    <label class="font-semibold text-gray-600">Landmark Name</label>
                                    <input wire:model="landmark_name" type="text"
                                        class="w-full border-gray-300 rounded-md py-1.5 px-2">
                                </div>
                                <div>
                                    <label class="font-semibold text-gray-600">Latitude</label>
                                    <input wire:model="latitude" type="text"
                                        class="w-full border-gray-300 rounded-md py-1.5 px-2">
                                </div>
                                <div>
                                    <label class="font-semibold text-gray-600">Longitude</label>
                                    <input wire:model="longitude" type="text"
                                        class="w-full border-gray-300 rounded-md py-1.5 px-2">
                                </div>
                                <div class="flex justify-end gap-2 pt-2">
                                    <button type="button" wire:click="toggleAddLandmark"
                                        class="text-gray-600 hover:bg-gray-200 rounded-md px-3 py-1.5">Cancel</button>
                                    <button type="submit"
                                        class="bg-[rgb(28,223,160)] text-white px-3 py-1.5 rounded-md hover:bg-[rgb(28,223,160)]/80">
                                        Save Landmark
                                    </button>
                                </div>
                            </form>
                        </div>

                        @if ($landmarks && $landmarks->count() > 0)
                            <div class="overflow-y-auto border border-gray-200 rounded-lg max-h-80">
                                <table class="min-w-full divide-y divide-gray-200 text-xs">
                                    <thead class="bg-gray-50 text-gray-600 uppercase text-[11px] **sticky top-0**">
                                        <tr>
                                            <th class="px-3 py-2 text-left bg-gray-50">Landmark Name</th>
                                            <th class="px-3 py-2 text-left bg-gray-50">Latitude</th>
                                            <th class="px-3 py-2 text-left bg-gray-50">Longitude</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($landmarks as $landmark)
                                            <tr x-show="filterLandmark({{ json_encode($landmark) }})" class="hover:bg-gray-50">
                                                <td class="px-3 py-2 font-semibold text-[#002244]">{{ $landmark->place }}</td>
                                                <td class="px-3 py-2">{{ $landmark->latitude }}</td>
                                                <td class="px-3 py-2">{{ $landmark->longitude }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-500 text-xs italic">No landmarks found for this barangay.</p>
                        @endif
                    </div>
                @else
                    <p class="text-gray-500 text-xs italic">Select a barangay to view details.</p>
                @endif
            </div>
        </div>
    </main>
</div>