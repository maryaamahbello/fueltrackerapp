<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in and is a station operator
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'station_operator') {
    header('Location: login.php');
    exit;
}

$db = getDB();
$conn = $db->getConnection();

// Get operator's station(s)
$query = "SELECT * FROM filling_stations WHERE operator_id = ? AND status = 'active'";
$stmt = $db->prepare($query);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$stations = [];
while ($row = $result->fetch_assoc()) {
    $stations[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Dashboard - Fuel Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-blue-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg"
     class="h-8 w-8 text-green-600"
     fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M3 21h18M9 8h6m-6 4h6m-6 4h6M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16" />
</svg>

                    <div>
                    <h1 class="text-xl md:text-2xl font-bold text-green-600">Station Operator</h1>
                        <p class="text-sm text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                    </div>
                </div>
     <div class="flex flex-wrap gap-4 justify-center">
    <!-- View Map -->
    <a href="map.php"
       class="flex items-center gap-2 text-green-600 hover:text-green-800 font-semibold transition cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-5 w-5"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 01.553-.894L9 2m0 18l6-3m-6 3V2m6 15l5.447 2.724A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 13l-6 3" />
        </svg>
        View Map
    </a>

    <!-- Logout -->
    <a href="logout.php"
       class="flex items-center gap-2 text-red-600 hover:text-red-800 font-semibold transition cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-5 w-5"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5" />
        </svg>
        Logout
    </a>
</div>


                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-6 md:py-8">
        <?php if (empty($stations)): ?>
            <!-- No Station Assigned -->
            <div class="max-w-2xl mx-auto">
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-lg shadow-md">
                    <div class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg"
     class="h-10 w-10 text-yellow-500 mr-4"
     fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M12 9v2m0 4h.01M5.062 19h13.876c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.33 16c-.77 1.333.192 3 1.732 3z" />
</svg>

                        <div>
                            <p class="font-bold text-lg text-yellow-800 mb-2">No Station Assigned</p>
                            <p class="text-yellow-700">You don't have any filling station assigned to your account. Please contact the administrator.</p>
                            <a href="index.php" class="inline-block mt-4 bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700">
                                Go to Home Page
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Station Selector (if multiple) -->
            <?php if (count($stations) > 1): ?>
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
                    <label class="block text-sm font-semibold mb-2 text-gray-700">Select Your Station:</label>
                    <select id="stationSelect" class="w-full border-2 border-green-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-base">
                        <?php foreach ($stations as $station): ?>
                            <option value="<?php echo $station['station_id']; ?>">
                                <?php echo htmlspecialchars($station['station_name']); ?> - <?php echo htmlspecialchars($station['area']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <input type="hidden" id="stationSelect" value="<?php echo $stations[0]['station_id']; ?>">
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
                    <div class="flex items-center space-x-3">
                        <span class="text-3xl">🏪</span>
                        <div>
                            <h2 class="text-xl md:text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($stations[0]['station_name']); ?></h2>
                            <p class="text-sm md:text-base text-gray-600">📍 <?php echo htmlspecialchars($stations[0]['address']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Current Prices Display -->
            <div class="bg-white rounded-lg shadow-md p-4 md:p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg md:text-xl font-bold text-gray-800 flex items-center gap-2">
  <svg xmlns="http://www.w3.org/2000/svg"
       class="h-6 w-6 text-green-600"
       fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M11 3v18m4-14v14m4-10v10M3 13v8" />
  </svg>
  Current Status
</h2>

                    <span id="lastUpdated" class="text-xs md:text-sm text-gray-500"></span>
                </div>
                <div id="currentPrices" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
                    <!-- Loaded via JavaScript -->
                    <div class="col-span-full text-center py-8 text-gray-400">
                        <div class="animate-pulse">Loading prices...</div>
                    </div>
                </div>
            </div>

            <!-- Update Fuel Prices Form -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg shadow-lg p-4 md:p-6">
                <h2 class="text-lg md:text-xl font-bold mb-4 text-gray-800 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
     class="h-6 w-6 text-green-600 mr-2"
     fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.862 4.487z" />
</svg>

                    Update Fuel Prices & Availability
                </h2>
                
                <form id="updateForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <!-- PMS (Petrol) -->
                        <div class="bg-white border-2 border-green-200 rounded-lg p-4 hover:shadow-lg transition">
                            <div class="flex items-center mb-3">
                               <svg xmlns="http://www.w3.org/2000/svg"
     class="h-8 w-8 text-green-600 mr-3"
     fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M3 7h6m6 0h6M5 7v14m14-14v14M9 7V3h6v4" />
</svg>

                                <h3 class="font-bold text-lg text-gray-800">PMS (Petrol)</h3>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-semibold mb-1 text-gray-700">Price (₦)</label>
                                    <input type="number" name="price_1" step="0.01" min="0" 
                                        class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                        placeholder="0.00" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1 text-gray-700">Status</label>
                                    <select name="status_1" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                        <option value="available">✅ Available</option>
                                        <option value="limited">⚠️ Limited</option>
                                        <option value="out_of_stock">❌ Out of Stock</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- AGO (Diesel) -->
                        <div class="bg-white border-2 border-blue-200 rounded-lg p-4 hover:shadow-lg transition">
                            <div class="flex items-center mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg"
     class="h-8 w-8 text-green-600 mr-3"
     fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M3 7h6m6 0h6M5 7v14m14-14v14M9 7V3h6v4" />
</svg>

                                <h3 class="font-bold text-lg text-gray-800">AGO (Diesel)</h3>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-semibold mb-1 text-gray-700">Price (₦)</label>
                                    <input type="number" name="price_2" step="0.01" min="0" 
                                        class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="0.00" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1 text-gray-700">Status</label>
                                    <select name="status_2" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                        <option value="available">✅ Available</option>
                                        <option value="limited">⚠️ Limited</option>
                                        <option value="out_of_stock">❌ Out of Stock</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- DPK (Kerosene) -->
                        <div class="bg-white border-2 border-yellow-200 rounded-lg p-4 hover:shadow-lg transition">
                            <div class="flex items-center mb-3">
                               <svg xmlns="http://www.w3.org/2000/svg"
     class="h-8 w-8 text-green-600 mr-3"
     fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M3 7h6m6 0h6M5 7v14m14-14v14M9 7V3h6v4" />
</svg>

                                <h3 class="font-bold text-lg text-gray-800">DPK (Kerosene)</h3>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-semibold mb-1 text-gray-700">Price (₦)</label>
                                    <input type="number" name="price_3" step="0.01" min="0" 
                                        class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                                        placeholder="0.00" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1 text-gray-700">Status</label>
                                    <select name="status_3" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" required>
                                        <option value="available">✅ Available</option>
                                        <option value="limited">⚠️ Limited</option>
                                        <option value="out_of_stock">❌ Out of Stock</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- LPG (Gas) -->
                        <div class="bg-white border-2 border-purple-200 rounded-lg p-4 hover:shadow-lg transition">
                            <div class="flex items-center mb-3">
                               <svg xmlns="http://www.w3.org/2000/svg"
     class="h-8 w-8 text-green-600 mr-3"
     fill="none" viewBox="0 0 24 24" stroke="currentColor">
  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M3 7h6m6 0h6M5 7v14m14-14v14M9 7V3h6v4" />
</svg>

                                <h3 class="font-bold text-lg text-gray-800">LPG (Gas)</h3>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-semibold mb-1 text-gray-700">Price (₦)</label>
                                    <input type="number" name="price_4" step="0.01" min="0" 
                                        class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                        placeholder="0.00" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1 text-gray-700">Status</label>
                                    <select name="status_4" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                        <option value="available">✅ Available</option>
                                        <option value="limited">⚠️ Limited</option>
                                        <option value="out_of_stock">❌ Out of Stock</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-center">
                        <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-bold text-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                            <span class="flex items-center gap-2">
  <svg xmlns="http://www.w3.org/2000/svg"
       class="h-5 w-5"
       fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M17 16v-4a4 4 0 00-8 0v4M5 12h14" />
  </svg>
  Update Prices & Availability
</span>

                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const stationSelect = document.getElementById('stationSelect');
        
        if (stationSelect) {
            stationSelect.addEventListener('change', loadCurrentPrices);
            loadCurrentPrices();
        }

        function loadCurrentPrices() {
            const stationId = stationSelect.value;
            
            fetch(`api/get_fuel_availability.php?station_id=${stationId}`)
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('currentPrices');
                    if (data.fuels && data.fuels.length > 0) {
                        const statusColors = {
                            'available': 'bg-green-100 text-green-800 border-green-300',
                            'limited': 'bg-yellow-100 text-yellow-800 border-yellow-300',
                            'out_of_stock': 'bg-red-100 text-red-800 border-red-300'
                     const icons = {
    1: `
    <svg class="h-10 w-10 text-green-600 mx-auto"
         xmlns="http://www.w3.org/2000/svg" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 7h6m6 0h6M5 7v14m14-14v14M9 7V3h6v4" />
    </svg>`,

    2: `
    <svg class="h-10 w-10 text-blue-600 mx-auto"
         xmlns="http://www.w3.org/2000/svg" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM3 5h11l3 5h4v7h-2" />
    </svg>`,

    3: `
    <svg class="h-10 w-10 text-yellow-500 mx-auto"
         xmlns="http://www.w3.org/2000/svg" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 2L7 12h10L12 2z" />
    </svg>`,

    4: `
    <svg class="h-10 w-10 text-purple-600 mx-auto"
         xmlns="http://www.w3.org/2000/svg" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 21h18M6 21V9a6 6 0 1112 0v12" />
    </svg>`
};

                        container.innerHTML = data.fuels.map(fuel => `
                            <div class="border-2 rounded-lg p-4 ${statusColors[fuel.availability_status]} transform hover:scale-105 transition">
                                <div class="text-3xl mb-2">${icons[fuel.fuel_type_id]}</div>
                                <h4 class="font-bold text-base mb-2">${fuel.fuel_name}</h4>
                                <p class="text-2xl font-bold mb-2">₦${parseFloat(fuel.price).toFixed(2)}</p>
                                <p class="text-sm font-semibold uppercase">${fuel.availability_status.replace('_', ' ')}</p>
                            </div>
                        `).join('');
                        
                        // Populate form
                        data.fuels.forEach(fuel => {
                            document.querySelector(`input[name="price_${fuel.fuel_type_id}"]`).value = fuel.price;
                            document.querySelector(`select[name="status_${fuel.fuel_type_id}"]`).value = fuel.availability_status;
                        });
                        
                        if (data.fuels.length > 0) {
                            document.getElementById('lastUpdated').textContent = 
                                'Last updated: ' + new Date(data.fuels[0].last_updated).toLocaleString();
                        }
                    } else {
                        container.innerHTML = '<p class="text-gray-500 col-span-full text-center py-8">No data available. Please update prices below.</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('currentPrices').innerHTML = 
                        '<p class="text-red-500 col-span-full text-center">Error loading data. Please refresh the page.</p>';
                });
        }

        document.getElementById('updateForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const stationId = stationSelect.value;
            const formData = new FormData(this);
            formData.append('station_id', stationId);
            
            // Show loading state
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.innerHTML = '⏳ Updating...';
            btn.disabled = true;
            
            fetch('api/update_fuel_data.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                
                if (data.success) {
                    // Success animation
                    btn.innerHTML = '✅ Updated Successfully!';
                    btn.classList.add('bg-green-700');
                    
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.classList.remove('bg-green-700');
                    }, 2000);
                    
                    loadCurrentPrices();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                alert('Error updating data. Please try again.');
                console.error('Error:', error);
            });
        });
    </script>
</body>
</html>