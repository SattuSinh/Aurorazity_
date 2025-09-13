<?php
include __DIR__ . '/../db/db.php'; // Adjust path to db.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST data
    $firstName = $_POST['firstName'] ?? '';
    $lastName  = $_POST['lastName'] ?? '';
    $email     = $_POST['email'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $username  = $_POST['username'] ?? '';
    $password  = $_POST['password'] ?? '';
    $budgetMin = $_POST['budgetMin'] ?? 0;
    $budgetMax = $_POST['budgetMax'] ?? 0;
    $propertyTypes = $_POST['propertyTypes'] ?? '';
    $locations = $_POST['locations'] ?? '';

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email or username already exists
    $checkSql = "SELECT * FROM buyers WHERE email = ? OR username = ?";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email or Username already exists.']);
        exit;
    }

    // Insert new buyer
    $insertSql = "INSERT INTO buyers (first_name, last_name, email, phone, username, password, budget_min, budget_max, property_types, locations) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param("ssssssiiss", $firstName, $lastName, $email, $phone, $username, $hashedPassword, $budgetMin, $budgetMax, $propertyTypes, $locations);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Registration failed']);
    }

    $stmt->close();
    $conn->close();
}
?>
