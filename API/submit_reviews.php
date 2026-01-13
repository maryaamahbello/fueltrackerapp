<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to submit a review']);
    exit;
}

$stationId = isset($_POST['station_id']) ? intval($_POST['station_id']) : 0;
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
$reviewText = isset($_POST['review_text']) ? trim($_POST['review_text']) : '';

// Validation
if ($stationId === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid station ID']);
    exit;
}

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Rating must be between 1 and 5']);
    exit;
}

$db = getDB();
$conn = $db->getConnection();

// Check if user has already reviewed this station
$checkQuery = "SELECT review_id FROM ratings_reviews WHERE station_id = ? AND user_id = ?";
$checkStmt = $db->prepare($checkQuery);
$checkStmt->bind_param('ii', $stationId, $_SESSION['user_id']);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {
    // Update existing review
    $query = "UPDATE ratings_reviews SET rating = ?, review_text = ?, created_at = CURRENT_TIMESTAMP 
              WHERE station_id = ? AND user_id = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param('isii', $rating, $reviewText, $stationId, $_SESSION['user_id']);
} else {
    // Insert new review
    $query = "INSERT INTO ratings_reviews (station_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->bind_param('iiis', $stationId, $_SESSION['user_id'], $rating, $reviewText);
}

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Review submitted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Error submitting review'
    ]);
}

$stmt->close();
$db->close();
?>