<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$db = getDB();
$conn = $db->getConnection();

$query = "SELECT DISTINCT area FROM filling_stations WHERE status = 'active' ORDER BY area";
$result = $conn->query($query);

$areas = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $areas[] = $row['area'];
    }
}

echo json_encode([
    'success' => true,
    'areas' => $areas
]);

$db->close();
?>