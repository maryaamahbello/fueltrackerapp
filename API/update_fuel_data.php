<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// Check if user is logged in and is a station operator
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'station_operator') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$stationId = isset($_POST['station_id']) ? intval($_POST['station_id']) : 0;

if ($stationId === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid station ID']);
    exit;
}

$db = getDB();
$conn = $db->getConnection();

// Verify that this station belongs to the operator
$query = "SELECT station_id FROM filling_stations WHERE station_id = ? AND operator_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param('ii', $stationId, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'You do not have permission to update this station']);
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Update fuel prices and availability for all 4 fuel types
    for ($fuelType = 1; $fuelType <= 4; $fuelType++) {
        $price = isset($_POST["price_$fuelType"]) ? floatval($_POST["price_$fuelType"]) : 0;
        $status = isset($_POST["status_$fuelType"]) ? $_POST["status_$fuelType"] : 'out_of_stock';
        
        if ($price <= 0) {
            throw new Exception("Invalid price for fuel type $fuelType");
        }
        
        // Check if record exists
        $checkQuery = "SELECT price FROM fuel_availability WHERE station_id = ? AND fuel_type_id = ?";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bind_param('ii', $stationId, $fuelType);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            // Update existing record
            $oldPrice = $checkResult->fetch_assoc()['price'];
            
            $updateQuery = "UPDATE fuel_availability 
                          SET price = ?, availability_status = ?, updated_by = ?, last_updated = CURRENT_TIMESTAMP
                          WHERE station_id = ? AND fuel_type_id = ?";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bind_param('dsiii', $price, $status, $_SESSION['user_id'], $stationId, $fuelType);
            $updateStmt->execute();
            
            // Log price change in history if price changed
            if ($oldPrice != $price) {
                $historyQuery = "INSERT INTO price_history (station_id, fuel_type_id, old_price, new_price, changed_by) 
                               VALUES (?, ?, ?, ?, ?)";
                $historyStmt = $db->prepare($historyQuery);
                $historyStmt->bind_param('iiddi', $stationId, $fuelType, $oldPrice, $price, $_SESSION['user_id']);
                $historyStmt->execute();
            }
        } else {
            // Insert new record
            $insertQuery = "INSERT INTO fuel_availability (station_id, fuel_type_id, price, availability_status, updated_by) 
                          VALUES (?, ?, ?, ?, ?)";
            $insertStmt = $db->prepare($insertQuery);
            $insertStmt->bind_param('iidsi', $stationId, $fuelType, $price, $status, $_SESSION['user_id']);
            $insertStmt->execute();
            
            // Log in price history
            $historyQuery = "INSERT INTO price_history (station_id, fuel_type_id, old_price, new_price, changed_by) 
                           VALUES (?, ?, NULL, ?, ?)";
            $historyStmt = $db->prepare($historyQuery);
            $historyStmt->bind_param('iidi', $stationId, $fuelType, $price, $_SESSION['user_id']);
            $historyStmt->execute();
        }
    }
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Fuel prices and availability updated successfully'
    ]);
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => 'Error updating data: ' . $e->getMessage()
    ]);
}

$db->close();
?>