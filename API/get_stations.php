<?php
header('Content-Type: application/json');

// Check if database file exists
if (!file_exists('../config/database.php')) {
    echo json_encode([
        'success' => false,
        'message' => 'Database configuration file not found',
        'stations' => [],
        'count' => 0
    ]);
    exit;
}

require_once '../config/database.php';

// Check if getDB function exists
if (!function_exists('getDB')) {
    echo json_encode([
        'success' => false,
        'message' => 'Database function not available',
        'stations' => [],
        'count' => 0
    ]);
    exit;
}

try {
    $db = getDB();
    $conn = $db->getConnection();
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $e->getMessage(),
        'stations' => [],
        'count' => 0
    ]);
    exit;
}

// Get filter parameters
$search = isset($_GET['search']) ? $db->escape($_GET['search']) : '';
$area = isset($_GET['area']) ? $db->escape($_GET['area']) : '';
$fuelType = isset($_GET['fuel_type']) ? intval($_GET['fuel_type']) : 0;
$availability = isset($_GET['availability']) ? $db->escape($_GET['availability']) : '';
$userLat = isset($_GET['user_lat']) && $_GET['user_lat'] !== '' ? floatval($_GET['user_lat']) : null;
$userLng = isset($_GET['user_lng']) && $_GET['user_lng'] !== '' ? floatval($_GET['user_lng']) : null;

// Build query
$query = "SELECT DISTINCT
    fs.station_id,
    fs.station_name,
    fs.address,
    fs.area,
    fs.latitude,
    fs.longitude,
    fs.phone,
    AVG(rr.rating) as average_rating,
    COUNT(DISTINCT rr.review_id) as total_reviews";

// Add distance calculation if user location is provided
if ($userLat !== null && $userLng !== null) {
    $query .= ",
    (6371 * acos(cos(radians($userLat)) * cos(radians(fs.latitude)) * 
    cos(radians(fs.longitude) - radians($userLng)) + 
    sin(radians($userLat)) * sin(radians(fs.latitude)))) AS distance";
}

$query .= " FROM filling_stations fs
    LEFT JOIN ratings_reviews rr ON fs.station_id = rr.station_id";

// Add joins for fuel type and availability filters
if ($fuelType > 0 || $availability !== '') {
    $query .= " LEFT JOIN fuel_availability fa ON fs.station_id = fa.station_id";
}

$query .= " WHERE fs.status = 'active'";

// Apply filters
if ($search !== '') {
    $query .= " AND (fs.station_name LIKE '%$search%' OR fs.address LIKE '%$search%' OR fs.area LIKE '%$search%')";
}

if ($area !== '') {
    $query .= " AND fs.area = '$area'";
}

if ($fuelType > 0) {
    $query .= " AND fa.fuel_type_id = $fuelType";
}

if ($availability !== '') {
    $query .= " AND fa.availability_status = '$availability'";
}

$query .= " GROUP BY fs.station_id";

// Order by distance if user location is available
if ($userLat !== null && $userLng !== null) {
    $query .= " ORDER BY distance ASC";
} else {
    $query .= " ORDER BY fs.station_name ASC";
}

$result = $conn->query($query);

$stations = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $stations[] = [
            'station_id' => $row['station_id'],
            'station_name' => $row['station_name'],
            'address' => $row['address'],
            'area' => $row['area'],
            'latitude' => floatval($row['latitude']),
            'longitude' => floatval($row['longitude']),
            'phone' => $row['phone'],
            'average_rating' => $row['average_rating'] ? floatval($row['average_rating']) : null,
            'total_reviews' => intval($row['total_reviews']),
            'distance' => isset($row['distance']) ? floatval($row['distance']) : null
        ];
    }
}

echo json_encode([
    'success' => true,
    'stations' => $stations,
    'count' => count($stations)
]);

$db->close();
?>