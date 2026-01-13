<?php
session_start();
require_once 'config/database.php';

$stationId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($stationId === 0) {
    header('Location: index.php');
    exit;
}

$db = getDB();
$conn = $db->getConnection();

// Get station details
$query = "SELECT 
    fs.*,
    AVG(rr.rating) as average_rating,
    COUNT(DISTINCT rr.review_id) as total_reviews
FROM filling_stations fs
LEFT JOIN ratings_reviews rr ON fs.station_id = rr.station_id
WHERE fs.station_id = ?
GROUP BY fs.station_id";

$stmt = $db->prepare($query);
$stmt->bind_param('i', $stationId);
$stmt->execute();
$result = $stmt->get_result();
$station = $result->fetch_assoc();

if (!$station) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($station['station_name']); ?> - Fuel Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        #stationMap { height: 300px; width: 100%; }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-green-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold">SmartPetro Kano</a>
                <a href="index.php" class="bg-white text-green-600 px-4 py-2 rounded hover:bg-green-50">← Back to Map</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Station Info -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h1 class="text-3xl font-bold mb-2"><?php echo htmlspecialchars($station['station_name']); ?></h1>
                    <div class="flex items-center mb-4">
                        <span class="text-yellow-500 text-2xl mr-2">⭐</span>
                        <span class="text-xl font-bold"><?php echo $station['average_rating'] ? number_format($station['average_rating'], 1) : 'N/A'; ?></span>
                        <span class="text-gray-600 ml-2">(<?php echo $station['total_reviews']; ?> reviews)</span>
                    </div>
                    
                    <div class="space-y-2 text-gray-700">
                        <p><strong>📍 Address:</strong> <?php echo htmlspecialchars($station['address']); ?></p>
                        <p><strong>🏘️ Area:</strong> <?php echo htmlspecialchars($station['area']); ?></p>
                        <?php if ($station['phone']): ?>
                            <p><strong>📞 Phone:</strong> <?php echo htmlspecialchars($station['phone']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Fuel Availability -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">Fuel Prices & Availability</h2>
                    <div id="fuelList" class="space-y-3">
                        <!-- Loaded via JavaScript -->
                    </div>
                    <p class="text-xs text-gray-500 mt-4">Last updated: <span id="lastUpdated"></span></p>
                </div>

                <!-- Reviews Section -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">Reviews & Ratings</h2>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="mb-6 p-4 bg-gray-50 rounded">
                            <h3 class="font-bold mb-3">Leave a Review</h3>
                            <form id="reviewForm">
                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-2">Rating</label>
                                    <div class="flex space-x-2">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <button type="button" onclick="setRating(<?php echo $i; ?>)" 
                                                class="star text-3xl text-gray-300 hover:text-yellow-500" data-rating="<?php echo $i; ?>">★</button>
                                        <?php endfor; ?>
                                    </div>
                                    <input type="hidden" id="rating" name="rating" required>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-2">Review</label>
                                    <textarea id="reviewText" name="review" rows="3" 
                                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                                        placeholder="Share your experience..."></textarea>
                                </div>
                                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">
                                    Submit Review
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-600 mb-4">Please <a href="login.php" class="text-green-600 hover:underline">login</a> to leave a review.</p>
                    <?php endif; ?>

                    <div id="reviewsList" class="space-y-4">
                        <!-- Reviews loaded via JavaScript -->
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Map -->
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="font-bold mb-3">Location</h3>
                    <div id="stationMap"></div>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $station['latitude']; ?>,<?php echo $station['longitude']; ?>" 
                        target="_blank" class="mt-3 block text-center bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Get Directions
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="font-bold mb-3">Quick Stats</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Reviews:</span>
                            <span class="font-bold"><?php echo $station['total_reviews']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Average Rating:</span>
                            <span class="font-bold"><?php echo $station['average_rating'] ? number_format($station['average_rating'], 1) : 'N/A'; ?> ⭐</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const stationId = <?php echo $stationId; ?>;
        const stationLat = <?php echo $station['latitude']; ?>;
        const stationLng = <?php echo $station['longitude']; ?>;
        let selectedRating = 0;

        // Initialize map
        const map = L.map('stationMap').setView([stationLat, stationLng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        L.marker([stationLat, stationLng]).addTo(map);

        // Load fuel availability
        function loadFuelData() {
            fetch(`api/get_fuel_availability.php?station_id=${stationId}`)
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('fuelList');
                    if (data.fuels && data.fuels.length > 0) {
                        const statusColors = {
                            'available': 'bg-green-500 text-white',
                            'limited': 'bg-yellow-500 text-white',
                            'out_of_stock': 'bg-red-500 text-white'
                        };
                        
                        container.innerHTML = data.fuels.map(fuel => `
                            <div class="flex justify-between items-center p-4 border rounded">
                                <div>
                                    <h4 class="font-bold text-lg">${fuel.fuel_name}</h4>
                                    <p class="text-sm text-gray-600">Last updated: ${new Date(fuel.last_updated).toLocaleString()}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-green-600">₦${parseFloat(fuel.price).toFixed(2)}</p>
                                    <span class="px-3 py-1 rounded text-sm ${statusColors[fuel.availability_status]}">
                                        ${fuel.availability_status.replace('_', ' ').toUpperCase()}
                                    </span>
                                </div>
                            </div>
                        `).join('');
                        
                        // Update last updated time
                        if (data.fuels.length > 0) {
                            document.getElementById('lastUpdated').textContent = 
                                new Date(data.fuels[0].last_updated).toLocaleString();
                        }
                    } else {
                        container.innerHTML = '<p class="text-gray-500">No fuel data available</p>';
                    }
                });
        }

        // Load reviews
        function loadReviews() {
            fetch(`api/get_reviews.php?station_id=${stationId}`)
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('reviewsList');
                    if (data.reviews && data.reviews.length > 0) {
                        container.innerHTML = data.reviews.map(review => `
                            <div class="border-b pb-4">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-bold">${review.full_name}</p>
                                        <p class="text-yellow-500">${'★'.repeat(review.rating)}${'☆'.repeat(5-review.rating)}</p>
                                    </div>
                                    <span class="text-sm text-gray-500">${new Date(review.created_at).toLocaleDateString()}</span>
                                </div>
                                ${review.review_text ? `<p class="text-gray-700">${review.review_text}</p>` : ''}
                            </div>
                        `).join('');
                    } else {
                        container.innerHTML = '<p class="text-gray-500">No reviews yet. Be the first to review!</p>';
                    }
                });
        }

        // Set rating
        function setRating(rating) {
            selectedRating = rating;
            document.getElementById('rating').value = rating;
            
            document.querySelectorAll('.star').forEach((star, index) => {
                if (index < rating) {
                    star.classList.remove('text-gray-300');
                    star.classList.add('text-yellow-500');
                } else {
                    star.classList.add('text-gray-300');
                    star.classList.remove('text-yellow-500');
                }
            });
        }

        // Submit review
        <?php if (isset($_SESSION['user_id'])): ?>
        document.getElementById('reviewForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (selectedRating === 0) {
                alert('Please select a rating');
                return;
            }
            
            const formData = new FormData();
            formData.append('station_id', stationId);
            formData.append('rating', selectedRating);
            formData.append('review_text', document.getElementById('reviewText').value);
            
            fetch('api/submit_review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Review submitted successfully!');
                    document.getElementById('reviewText').value = '';
                    setRating(0);
                    loadReviews();
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        });
        <?php endif; ?>

        // Load data on page load
        loadFuelData();
        loadReviews();
    </script>
</body>
</html>