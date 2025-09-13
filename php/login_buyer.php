<?php
include __DIR__ . '/../db/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Fetch buyer from database
    $sql = "SELECT * FROM buyers WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid username or password.']);
        exit;
    }

    $buyer = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $buyer['password'])) {
        echo json_encode(['status' => 'success', 'message' => 'Login successful', 'userData' => $buyer]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid username or password.']);
    }

    $stmt->close();
    $conn->close();
}
?>
