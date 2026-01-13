<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Add error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in JSON response

require_once '../config/database.php';

// Check if station_id is provided
if (!isset($_GET['station_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Station ID is required',
        'fuels' => []
    ]);
    exit;
}

$stationId = intval($_GET['station_id']);

if ($stationId === 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid station ID',
        'fuels' => []
    ]);
    exit;
}

try {
    $db = getDB();
    $conn = $db->getConnection();

    $query = "SELECT 
        ft.fuel_type_id,
        ft.fuel_name,
        fa.price,
        fa.availability_status,
        fa.last_updated
    FROM fuel_availability fa
    JOIN fuel_types ft ON fa.fuel_type_id = ft.fuel_type_id
    WHERE fa.station_id = ?
    ORDER BY ft.fuel_type_id";

    $stmt = $db->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }
    
    $stmt->bind_param('i', $stationId);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute query: " . $stmt->error);
    }
    
    $result = $stmt->get_result();

    $fuels = [];
    while ($row = $result->fetch_assoc()) {
        $fuels[] = [
            'fuel_type_id' => intval($row['fuel_type_id']),
            'fuel_name' => $row['fuel_name'],
            'price' => floatval($row['price']),
            'availability_status' => $row['availability_status'],
            'last_updated' => $row['last_updated']
        ];
    }

    echo json_encode([
        'success' => true,
        'fuels' => $fuels,
        'count' => count($fuels)
    ]);

    $stmt->close();
    $db->close();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'fuels' => []
    ]);
}
?>