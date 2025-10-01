<?php
header('Content-Type: application/json; charset=UTF-8');
error_reporting(0); // prevent warnings from breaking JSON
ini_set('display_errors', 0);

require_once "config.php"; // this must define $pdo

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name     = $_POST['name']     ?? '';
        $email    = $_POST['email']    ?? '';
        $password = $_POST['password'] ?? '';

        if (!$name || !$email || !$password) {
            echo json_encode([
                "success" => false,
                "message" => "All fields are required."
            ]);
            exit;
        }

        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "success" => false,
                "message" => "Email already registered."
            ]);
            exit;
        }

        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT)]);

        echo json_encode([
            "success" => true,
            "message" => "Registered successfully."
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Invalid request method."
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database error: " . $e->getMessage()
    ]);
}
exit;
