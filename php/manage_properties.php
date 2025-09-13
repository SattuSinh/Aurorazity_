<?php
include __DIR__ . '/../db/db.php';

$sql = "SELECT * FROM properties ORDER BY created_at DESC";
$result = $conn->query($sql);

$properties = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Split media filenames into array
        $row['media'] = $row['media'] ? explode(',', $row['media']) : [];
        $properties[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($properties);

$conn->close();
?>
