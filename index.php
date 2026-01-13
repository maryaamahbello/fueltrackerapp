<?php
session_start();
// Don't require database for the main page - APIs will handle it
// require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fuel Tracker - Kano State</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#e8f5e9',
                            100: '#c8e6c9',
                            200: '#a5d6a7',
                            300: '#81c784',
                            400: '#66bb6a',
                            500: '#4caf50',
                            600: '#43a047',
                            700: '#388e3c',
                            800: '#2e7d32',
                            900: '#1b5e20',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-slide-down {
            animation: slideDown 0.3s ease-out;
        }
        .glass-morphism {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #4caf50;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #388e3c;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary-50 via-blue-50 to-purple-50 min-h-screen">
    <!-- Modern Navigation with Glass Morphism -->
    <nav class="glass-morphism shadow-lg sticky top-0 z-50 border-b border-white/20">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <!-- Logo Section -->
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-br from-primary-600 to-primary-700 rounded-2xl p-3 shadow-lg transform hover:scale-105 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-primary-700 to-blue-600 bg-clip-text text-transparent">
                            SmartPetro
                        </h1>
                        <p class="text-sm text-gray-600 font-medium">Kano State, Nigeria</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-2 justify-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="flex items-center bg-primary-50 px-4 py-2 rounded-xl border border-primary-200">
                            <svg class="w-5 h-5 text-primary-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="text-sm font-semibold text-primary-800"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                        </div>
                        <?php if ($_SESSION['user_type'] === 'station_operator'): ?>
                            <a href="operator_dashboard.php" class="flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-700 text-white px-4 py-2 rounded-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-300 hover:-translate-y-0.5 shadow-lg font-semibold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="logout.php" class="flex items-center gap-2 bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600 transition-all duration-300 hover:-translate-y-0.5 shadow-lg font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-700 text-white px-4 py-2 rounded-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-300 hover:-translate-y-0.5 shadow-lg font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Login
                        </a>
                        <a href="register.php" class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 hover:-translate-y-0.5 shadow-lg font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8 md:py-12">
        <!-- Hero Section -->
        <div class="text-center mb-10 animate-slide-down">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Find Fuel Stations 
                <span class="bg-gradient-to-r from-primary-600 to-blue-600 bg-clip-text text-transparent">Near You</span>
            </h2>
            <p class="text-gray-600 text-lg md:text-xl max-w-2xl mx-auto">
                Real-time prices and availability across Kano State
            </p>
        </div>

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-3xl shadow-2xl p-6 md:p-8 mb-8 border border-gray-100">
            <div class="flex items-center mb-6">
                <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl p-3 mr-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800">Search & Filter Stations</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="searchStation" placeholder="Search by name or address..." 
                        class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-300 hover:border-gray-300">
                </div>
                
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <select id="filterArea" class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-300 hover:border-gray-300 appearance-none cursor-pointer">
                        <option value="">All Areas</option>
                    </select>
                </div>
                
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <select id="filterFuelType" class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-300 hover:border-gray-300 appearance-none cursor-pointer">
                        <option value="">All Fuel Types</option>
                        <option value="1">PMS (Petrol)</option>
                        <option value="2">AGO (Diesel)</option>
                        <option value="3">DPK (Kerosene)</option>
                        <option value="4">LPG (Gas)</option>
                    </select>
                </div>
                
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <select id="filterAvailability" class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-300 hover:border-gray-300 appearance-none cursor-pointer">
                        <option value="">All Status</option>
                        <option value="available">Available</option>
                        <option value="limited">Limited</option>
                        <option value="out_of_stock">Out of Stock</option>
                    </select>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3">
                <button onclick="getUserLocation()" class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3.5 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 hover:-translate-y-0.5 shadow-lg font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Use My Location
                </button>
                <button onclick="searchStations()" class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-primary-600 to-primary-700 text-white px-6 py-3.5 rounded-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-300 hover:-translate-y-0.5 shadow-lg font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search Stations
                </button>
            </div>
        </div>

        <!-- Stations List -->
        <div class="grid grid-cols-1 gap-8">
            <div class="space-y-6">
                <div class="bg-white rounded-3xl shadow-2xl p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl p-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800">Filling Stations</h3>
                        </div>
                        <span id="stationCount" class="bg-gradient-to-r from-primary-100 to-primary-200 text-primary-800 px-4 py-2 rounded-xl text-sm font-bold shadow-inner"></span>
                    </div>
                    <div id="stationsList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Stations will be loaded here by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white mt-16 py-8 shadow-2xl border-t border-gray-100">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-center md:text-left">
                    <p class="font-bold text-gray-800 text-lg">SmartPetro Kano</p>
                    <p class="text-sm text-gray-600 mt-1">Real-time fuel prices and availability for Kano State, Nigeria</p>
                </div>
                <div class="flex gap-4">
                    <a href="#" class="text-gray-600 hover:text-primary-600 transition-colors">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-primary-600 transition-colors">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        let userLocation = null;

        function getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        userLocation = [position.coords.latitude, position.coords.longitude];
                        loadStations();
                    },
                    (error) => {
                        alert('Unable to get your location. Showing all stations.');
                        loadStations();
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser.');
                loadStations();
            }
        }

        function loadStations() {
            const list = document.getElementById('stationsList');
            
            // Show loading state
            list.innerHTML = `
                <div class="col-span-full text-center py-16">
                    <div class="relative inline-block">
                        <svg class="w-16 h-16 text-primary-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 mt-4 font-medium">Loading stations...</p>
                </div>
            `;
            
            const search = document.getElementById('searchStation').value;
            const area = document.getElementById('filterArea').value;
            const fuelType = document.getElementById('filterFuelType').value;
            const availability = document.getElementById('filterAvailability').value;

            const params = new URLSearchParams({
                search: search,
                area: area,
                fuel_type: fuelType,
                availability: availability,
                user_lat: userLocation ? userLocation[0] : '',
                user_lng: userLocation ? userLocation[1] : ''
            });

            const apiUrl = `api/get_stations.php?${params}`;
            console.log('Fetching stations from:', apiUrl);

            fetch(apiUrl)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(text => {
                    console.log('Raw response:', text);
                    try {
                        const data = JSON.parse(text);
                        console.log('Parsed data:', data);
                        
                        if (data.success) {
                            displayStations(data.stations);
                            document.getElementById('stationCount').textContent = `${data.count} stations`;
                        } else {
                            throw new Error(data.message || 'Failed to load stations');
                        }
                    } catch (e) {
                        console.error('JSON parse error:', e);
                        throw new Error('Invalid response from server: ' + e.message);
                    }
                })
                .catch(error => {
                    console.error('Error loading stations:', error);
                    list.innerHTML = 
                        `<div class="col-span-full text-center py-12">
                            <svg class="w-16 h-16 text-red-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-red-500 font-semibold mb-2">Error loading stations</p>
                            <p class="text-sm text-gray-600 mb-4">${error.message}</p>
                            <button onclick="location.reload()" class="mt-4 bg-primary-600 text-white px-6 py-2 rounded-xl hover:bg-primary-700">Refresh</button>
                        </div>`;
                    document.getElementById('stationCount').textContent = '0 stations';
                });
        }

        function openInGoogleMaps(latitude, longitude, stationName) {
            const url = `https://www.google.com/maps/dir/?api=1&destination=${latitude},${longitude}&destination_place_id=${encodeURIComponent(stationName)}`;
            window.open(url, '_blank');
        }

        function displayStations(stations) {
            const list = document.getElementById('stationsList');
            
            if (!stations || stations.length === 0) {
                list.innerHTML = `
                    <div class="col-span-full text-center py-16">
                        <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <p class="text-gray-500 text-lg font-semibold mb-4">No stations found matching your criteria</p>
                        <button onclick="location.reload()" class="bg-gradient-to-r from-primary-600 to-primary-700 text-white px-6 py-3 rounded-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-300 hover:-translate-y-0.5 shadow-lg font-semibold">
                            Reset Filters
                        </button>
                    </div>
                `;
                return;
            }

            list.innerHTML = stations.map(station => `
                <div class="group border-2 border-gray-100 rounded-2xl p-5 hover:shadow-2xl hover:border-primary-300 transition-all duration-300 bg-gradient-to-br from-white to-gray-50">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <h4 class="font-bold text-lg text-gray-800 group-hover:text-primary-700 transition-colors cursor-pointer" onclick="viewStation(${station.station_id})">${station.station_name}</h4>
                            <div class="flex items-center gap-2 text-sm text-gray-600 mt-2">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="font-medium">${station.area}</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">${station.address}</p>
                        </div>
                        <div class="text-right ml-4">
                            <div class="flex items-center gap-1 text-yellow-500 font-bold">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span>${station.average_rating ? station.average_rating.toFixed(1) : 'N/A'}</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">${station.total_reviews || 0} reviews</div>
                        </div>
                    </div>
                    
                    <div class="mt-4 space-y-2" id="fuel-data-${station.station_id}">
                        <div class="flex items-center justify-center text-gray-400 text-sm py-2">
                            <svg class="w-4 h-4 animate-spin mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Loading prices...
                        </div>
                    </div>
                    
                    <div class="mt-4 flex flex-wrap gap-2">
                        ${station.distance ? `
                            <div class="flex items-center gap-2 text-sm text-blue-600 font-semibold bg-blue-50 px-3 py-2 rounded-xl">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                                ${station.distance.toFixed(2)} km away
                            </div>
                        ` : ''}
                        <button onclick="openInGoogleMaps(${station.latitude}, ${station.longitude}, '${station.station_name.replace(/'/g, "\\'")}')" class="flex items-center gap-2 text-sm bg-gradient-to-r from-primary-600 to-primary-700 text-white px-4 py-2 rounded-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-300 hover:-translate-y-0.5 shadow-md font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            Get Directions
                        </button>
                        <button onclick="viewStation(${station.station_id})" class="flex items-center gap-2 text-sm bg-white text-primary-700 border-2 border-primary-600 px-4 py-2 rounded-xl hover:bg-primary-50 transition-all duration-300 font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            View Details
                        </button>
                    </div>
                </div>
            `).join('');

            stations.forEach(station => loadFuelData(station.station_id));
        }

        function loadFuelData(stationId) {
            fetch(`api/get_fuel_availability.php?station_id=${stationId}`)
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById(`fuel-data-${stationId}`);
                    if (data.fuels && data.fuels.length > 0) {
                        const statusConfig = {
                            'available': { 
                                bg: 'bg-green-100', 
                                text: 'text-green-800',
                                icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>'
                            },
                            'limited': { 
                                bg: 'bg-yellow-100', 
                                text: 'text-yellow-800',
                                icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
                            },
                            'out_of_stock': { 
                                bg: 'bg-red-100', 
                                text: 'text-red-800',
                                icon: '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>'
                            }
                        };
                        
                        container.innerHTML = data.fuels.map(fuel => {
                            const status = statusConfig[fuel.availability_status];
                            return `
                                <div class="flex justify-between items-center text-sm bg-gray-50 px-4 py-3 rounded-xl border border-gray-100 hover:border-primary-200 transition-colors">
                                    <span class="font-semibold text-gray-700 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                        ${fuel.fuel_name}
                                    </span>
                                    <div class="flex items-center space-x-3">
                                        <span class="font-bold text-primary-700 text-base">₦${parseFloat(fuel.price).toFixed(2)}</span>
                                        <span class="px-3 py-1.5 rounded-lg text-xs font-bold ${status.bg} ${status.text} flex items-center gap-1">
                                            ${status.icon}
                                        </span>
                                    </div>
                                </div>
                            `;
                        }).join('');
                    } else {
                        container.innerHTML = '<p class="text-xs text-gray-400 text-center py-2">No fuel data available</p>';
                    }
                })
                .catch(error => {
                    console.error('Error loading fuel data:', error);
                    const container = document.getElementById(`fuel-data-${stationId}`);
                    if (container) {
                        container.innerHTML = '<p class="text-xs text-red-400 text-center py-2">Failed to load prices</p>';
                    }
                });
        }

        function viewStation(stationId) {
            window.location.href = `station_details.php?id=${stationId}`;
        }

        function searchStations() {
            loadStations();
        }

        function loadAreas() {
            fetch('api/get_areas.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.areas) {
                        const select = document.getElementById('filterArea');
                        data.areas.forEach(area => {
                            const option = document.createElement('option');
                            option.value = area;
                            option.textContent = area;
                            select.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading areas:', error);
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadAreas();
            loadStations();
        });

        document.getElementById('searchStation').addEventListener('input', debounce(searchStations, 500));
        document.getElementById('filterArea').addEventListener('change', searchStations);
        document.getElementById('filterFuelType').addEventListener('change', searchStations);
        document.getElementById('filterAvailability').addEventListener('change', searchStations);

        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
    </script>
</body>
</html>