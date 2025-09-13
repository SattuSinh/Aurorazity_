<?php
header("Content-Type: application/json");
include __DIR__ . '/../db/db.php';

// GET hero content
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM hero_content ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        echo json_encode([
            "status" => "success",
            "data" => [
                "title" => $row['title'],
                "subtitle" => $row['subtitle']
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "No hero content found"]);
    }
    exit;
}

// POST hero content (insert or update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $subtitle = $_POST['subtitle'] ?? '';

    $sql = "SELECT * FROM hero_content LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Update latest row
        $stmt = $conn->prepare("UPDATE hero_content SET title = ?, subtitle = ? WHERE id = (SELECT id FROM hero_content ORDER BY id DESC LIMIT 1)");
        $stmt->bind_param("ss", $title, $subtitle);
        $stmt->execute();
    } else {
        // Insert new
        $stmt = $conn->prepare("INSERT INTO hero_content (title, subtitle) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $subtitle);
        $stmt->execute();
    }

    echo json_encode(["status" => "success", "message" => "Hero content saved successfully"]);
    exit;
}
?>
