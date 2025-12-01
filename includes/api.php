<?php
header('Content-Type: application/json');
session_start();

// DATABASE CONFIG
$servername = "localhost";
$username = "root";
$password = "";
$database = "db_tracker";

// CONNECT
$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "Database connection failed"]);
    exit;
}

$conn->set_charset("utf8");

// ------------------------a
// HANDLE REQUEST TYPE
// ------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => "POST method required"]);
    exit;
}

$action = $_POST['action'] ?? '';

switch ($action) {

    // ------------------------------------------------------
    // STUDENT SIGNUP
    // ------------------------------------------------------
    case "student_signup":
        $fullname        = trim($_POST['fullname'] ?? '');
        $email           = trim($_POST['email'] ?? '');
        $student_id      = trim($_POST['student_id'] ?? '');
        $password        = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validation
        if (!$fullname || !$email || !$student_id || !$password || !$confirm_password) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "All fields are required"]);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Invalid email format"]);
            exit;
        }

        if ($password !== $confirm_password) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Passwords do not match"]);
            exit;
        }

        if (strlen($password) < 6) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Password must be at least 6 characters"]);
            exit;
        }

        // Check email
        $checkEmail = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        if ($checkEmail->get_result()->num_rows > 0) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => "Email already registered"]);
            exit;
        }

        // Check student_id
        $checkID = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
        $checkID->bind_param("s", $student_id);
        $checkID->execute();
        if ($checkID->get_result()->num_rows > 0) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => "Student ID already registered"]);
            exit;
        }

        // Insert
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("
            INSERT INTO students (fullname, email, student_id, password)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("ssss", $fullname, $email, $student_id, $hashed);

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(['success' => true, 'message' => "Account created successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => "Error creating account"]);
        }
        exit;


        // ------------------------------------------------------
        // STUDENT LOGIN
        // ------------------------------------------------------
    case "student_login":
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Email and password are required"]);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Invalid email format"]);
            exit;
        }

        // Find user
        $stmt = $conn->prepare("SELECT id, fullname, password FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => "Email or password incorrect"]);
            exit;
        }

        $user = $result->fetch_assoc();

        if (!password_verify($password, $user['password'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => "Email or password incorrect"]);
            exit;
        }

        // Success
        $_SESSION['student_id'] = $user['id'];
        $_SESSION['student_name'] = $user['fullname'];
        $_SESSION['student_email'] = $email;

        echo json_encode([
            'success' => true,
            'message' => "Login successful",
            'redirect' => '/event_tracker/pages/students-dashboard.php'


        ]);
        exit;

        // ------------------------------------------------------
        // INVALID ACTION
        // ------------------------------------------------------
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Invalid action"]);
        exit;
}

$conn->close();
