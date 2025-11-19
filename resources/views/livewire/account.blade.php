<div class="min-h-screen bg-[#003366] p-6 text-white">

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ url('home') }}" 
           class="inline-flex items-center px-4 py-2 bg-[#003366] border border-white text-white rounded-lg shadow hover:bg-[#002244] transition">
            ←
        </a>
    </div>

    <!-- Page Header -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 text-gray-800">
        <h1 class="text-2xl font-bold text-[#003366]">⚙️ Account Management</h1>
        <p class="text-gray-600">Manage your account settings, profile information, and password.</p>
    </div>

    <!-- Account Info Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Update Profile Form -->
        <div class="bg-white rounded-2xl shadow-lg p-6 text-gray-800 hover:shadow-xl transition">
            <h2 class="text-lg font-semibold text-[#003366] mb-4">👤 Update Profile</h2>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-[#003366] focus:border-[#003366] outline-none transition" placeholder="Enter your name">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-[#003366] focus:border-[#003366] outline-none transition" placeholder="Enter your email">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input type="text" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-[#003366] focus:border-[#003366] outline-none transition" placeholder="Enter your phone">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-[#003366] text-white rounded-lg shadow hover:bg-[#002244] transition">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password Form -->
        <div class="bg-white rounded-2xl shadow-lg p-6 text-gray-800 hover:shadow-xl transition">
            <h2 class="text-lg font-semibold text-[#003366] mb-4">🔒 Change Password</h2>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Current Password</label>
                    <input type="password" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-[#003366] focus:border-[#003366] outline-none transition" placeholder="Enter current password">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-[#003366] focus:border-[#003366] outline-none transition" placeholder="Enter new password">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                    <input type="password" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-[#003366] focus:border-[#003366] outline-none transition" placeholder="Confirm new password">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-[#003366] text-white rounded-lg shadow hover:bg-[#002244] transition">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Account Summary -->
    <div class="mt-6 bg-white rounded-2xl shadow-lg p-6 text-gray-800 hover:shadow-xl transition">
        <h2 class="text-lg font-semibold text-[#003366] mb-4">📋 Account Summary</h2>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700">
            <li><strong>Name:</strong> John Doe</li>
            <li><strong>Email:</strong> johndoe@example.com</li>
            <li><strong>Phone:</strong> +63 912 345 6789</li>
            <li><strong>Role:</strong> Administrator</li>
        </ul>
    </div>
</div>
