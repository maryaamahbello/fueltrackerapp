<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$db = getDB();
$conn = $db->getConnection();

// Get statistics
$stats = [];

// Total stations
$result = $db->query("SELECT COUNT(*) as count FROM filling_stations WHERE status = 'active'");
$stats['total_stations'] = $result->fetch_assoc()['count'];

// Total users
$result = $db->query("SELECT COUNT(*) as count FROM users");
$stats['total_users'] = $result->fetch_assoc()['count'];

// Total operators
$result = $db->query("SELECT COUNT(*) as count FROM users WHERE user_type = 'station_operator'");
$stats['total_operators'] = $result->fetch_assoc()['count'];

// Total reviews
$result = $db->query("SELECT COUNT(*) as count FROM ratings_reviews");
$stats['total_reviews'] = $result->fetch_assoc()['count'];

// Recent price updates (last 24 hours)
$result = $db->query("SELECT COUNT(*) as count FROM price_history WHERE changed_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)");
$stats['recent_updates'] = $result->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Fuel Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold">Admin Dashboard</h1>
                        <p class="text-sm text-blue-100">Fuel Tracker - Kano State</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm">👤 <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <a href="index.php" class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition font-semibold">
                        🗺️ View Map
                    </a>
                    <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition font-semibold">
                        🚪 Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Total Stations -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">Total Stations</p>
                        <h3 class="text-3xl font-bold mt-2"><?php echo $stats['total_stations']; ?></h3>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>

            <!-- Total Users -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">Total Users</p>
                        <h3 class="text-3xl font-bold mt-2"><?php echo $stats['total_users']; ?></h3>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>

            <!-- Operators -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">Operators</p>
                        <h3 class="text-3xl font-bold mt-2"><?php echo $stats['total_operators']; ?></h3>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
            </div>

            <!-- Total Reviews -->
            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm">Total Reviews</p>
                        <h3 class="text-3xl font-bold mt-2"><?php echo $stats['total_reviews']; ?></h3>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                </div>
            </div>

            <!-- Recent Updates -->
            <div class="bg-gradient-to-br from-red-500 to-red-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm">Updates (24h)</p>
                        <h3 class="text-3xl font-bold mt-2"><?php echo $stats['recent_updates']; ?></h3>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-red-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-lg shadow-lg mb-8">
            <div class="border-b border-gray-200">
                <nav class="flex flex-wrap -mb-px">
                    <button onclick="showTab('stations')" id="tab-stations" class="tab-button active px-6 py-4 text-sm font-medium border-b-2 border-blue-500 text-blue-600">
                        🏪 Stations Management
                    </button>
                    <button onclick="showTab('users')" id="tab-users" class="tab-button px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        👥 Users Management
                    </button>
                    <button onclick="showTab('prices')" id="tab-prices" class="tab-button px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        💰 Price History
                    </button>
                    <button onclick="showTab('reviews')" id="tab-reviews" class="tab-button px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        ⭐ Reviews
                    </button>
                </nav>
            </div>

            <!-- Tab Contents -->
            <div class="p-6">
                <!-- Stations Tab -->
                <div id="content-stations" class="tab-content">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-800">Filling Stations</h2>
                        <button onclick="showAddStationModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            ➕ Add New Station
                        </button>
                    </div>
                    <div id="stationsTable" class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Station Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Operator</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="stationsTableBody" class="divide-y divide-gray-200">
                                <!-- Loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Users Tab -->
                <div id="content-users" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">User Management</h2>
                    <div id="usersTable" class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody" class="divide-y divide-gray-200">
                                <!-- Loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Price History Tab -->
                <div id="content-prices" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Price Change History</h2>
                    <div id="priceHistoryTable" class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Station</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fuel Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Old Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">New Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Changed By</th>
                                </tr>
                            </thead>
                            <tbody id="priceHistoryTableBody" class="divide-y divide-gray-200">
                                <!-- Loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reviews Tab -->
                <div id="content-reviews" class="tab-content hidden">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">User Reviews</h2>
                    <div id="reviewsTable" class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Station</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Review</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="reviewsTableBody" class="divide-y divide-gray-200">
                                <!-- Loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Station Modal -->
    <div id="addStationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Add New Filling Station</h3>
                <button onclick="closeAddStationModal()" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <form id="addStationForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Station Name *</label>
                        <input type="text" name="station_name" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Area *</label>
                        <input type="text" name="area" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">Address *</label>
                        <textarea name="address" required class="w-full border rounded px-3 py-2" rows="2"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Latitude *</label>
                        <input type="number" step="0.00000001" name="latitude" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Longitude *</label>
                        <input type="number" step="0.00000001" name="longitude" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phone</label>
                        <input type="tel" name="phone" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Assign Operator</label>
                        <select name="operator_id" class="w-full border rounded px-3 py-2" id="operatorSelect">
                            <option value="">None</option>
                        </select>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeAddStationModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Add Station
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab switching
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active', 'border-blue-500', 'text-blue-600');
                button.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab content
            document.getElementById('content-' + tabName).classList.remove('hidden');
            
            // Add active class to clicked button
            const activeButton = document.getElementById('tab-' + tabName);
            activeButton.classList.add('active', 'border-blue-500', 'text-blue-600');
            activeButton.classList.remove('border-transparent', 'text-gray-500');
            
            // Load data for the selected tab
            loadTabData(tabName);
        }

        function loadTabData(tabName) {
            switch(tabName) {
                case 'stations':
                    loadStations();
                    break;
                case 'users':
                    loadUsers();
                    break;
                case 'prices':
                    loadPriceHistory();
                    break;
                case 'reviews':
                    loadReviews();
                    break;
            }
        }

        function loadStations() {
            fetch('api/admin_get_stations.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('stationsTableBody');
                    if (data.stations && data.stations.length > 0) {
                        tbody.innerHTML = data.stations.map(station => `
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${station.station_id}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">${station.station_name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${station.area}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${station.operator_name || 'Unassigned'}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${station.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                        ${station.status}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button onclick="viewStationDetails(${station.station_id})" class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                                    <button onclick="toggleStationStatus(${station.station_id}, '${station.status}')" class="text-yellow-600 hover:text-yellow-900">
                                        ${station.status === 'active' ? 'Deactivate' : 'Activate'}
                                    </button>
                                </td>
                            </tr>
                        `).join('');
                    } else {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-gray-500">No stations found</td></tr>';
                    }
                });
        }

        function loadUsers() {
            fetch('api/admin_get_users.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('usersTableBody');
                    if (data.users && data.users.length > 0) {
                        tbody.innerHTML = data.users.map(user => `
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${user.user_id}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">${user.full_name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${user.email}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${user.phone || 'N/A'}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
                                        user.user_type === 'admin' ? 'bg-purple-100 text-purple-800' :
                                        user.user_type === 'station_operator' ? 'bg-blue-100 text-blue-800' :
                                        'bg-gray-100 text-gray-800'
                                    }">
                                        ${user.user_type}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${new Date(user.created_at).toLocaleDateString()}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <button onclick="assignStation(${user.user_id})" class="text-blue-600 hover:text-blue-900">Assign Station</button>
                                </td>
                            </tr>
                        `).join('');
                    } else {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-8 text-gray-500">No users found</td></tr>';
                    }
                });
        }

        function loadPriceHistory() {
            fetch('api/admin_get_price_history.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('priceHistoryTableBody');
                    if (data.history && data.history.length > 0) {
                        tbody.innerHTML = data.history.map(item => `
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${new Date(item.changed_at).toLocaleString()}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${item.station_name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${item.fuel_name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">₦${parseFloat(item.old_price || 0).toFixed(2)}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">₦${parseFloat(item.new_price).toFixed(2)}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${item.changed_by_name}</td>
                            </tr>
                        `).join('');
                    } else {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-gray-500">No price history found</td></tr>';
                    }
                });
        }

        function loadReviews() {
            fetch('api/admin_get_reviews.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('reviewsTableBody');
                    if (data.reviews && data.reviews.length > 0) {
                        tbody.innerHTML = data.reviews.map(review => `
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm">${new Date(review.created_at).toLocaleDateString()}</td>
                                <td class="px-6 py-