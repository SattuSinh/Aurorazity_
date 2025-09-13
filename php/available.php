<?php
include __DIR__ . '/../db/db.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM properties ORDER BY created_at DESC");
$properties = [];

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $row['media'] = $row['media'] ? explode(',', $row['media']) : [];
        $properties[] = $row;
    }
}

echo json_encode($properties);
$conn->close();
?>
