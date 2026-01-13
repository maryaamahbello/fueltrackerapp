<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$stationId = isset($_GET['station_id']) ? intval($_GET['station_id']) : 0;

if ($stationId === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid station ID']);
    exit;
}

$db = getDB();
$conn = $db->getConnection();

$query = "SELECT 
    rr.review_id,
    rr.rating,
    rr.review_text,
    rr.created_at,
    u.full_name
FROM ratings_reviews rr
JOIN users u ON rr.user_id = u.user_id
WHERE rr.station_id = ?
ORDER BY rr.created_at DESC";

$stmt = $db->prepare($query);
$stmt->bind_param('i', $stationId);
$stmt->execute();
$result = $stmt->get_result();

$reviews = [];
while ($row = $result->fetch_assoc()) {
    $reviews[] = [
        'review_id' => $row['review_id'],
        'rating' => intval($row['rating']),
        'review_text' => $row['review_text'],
        'created_at' => $row['created_at'],
        'full_name' => $row['full_name']
    ];
}

echo json_encode([
    'success' => true,
    'reviews' => $reviews
]);

$stmt->close();
$db->close();
?>