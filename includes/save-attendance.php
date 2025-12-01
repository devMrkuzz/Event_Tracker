<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fix path
include __DIR__ . '/connection.php';

// Get JSON sent from fetch()
$data = json_decode(file_get_contents("php://input"), true);

$event_id = $data['event_id'] ?? '';
$name = $data['student_name'] ?? '';
$email = $data['student_email'] ?? '';
$program = $data['program_year'] ?? '';
$remarks = $data['remarks'] ?? '';


// Validate required fields
if (!$event_id || !$name || !$email || !$program) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "error" => "All fields are required"
    ]);
    exit;
}

// Prepare INSERT statement
$stmt = $conn->prepare("
    INSERT INTO attendance (event_id, student_name, student_email, program_year, remarks, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
");

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "error" => $conn->error
    ]);
    exit;
}

$stmt->bind_param("issss", $event_id, $name, $email, $program, $remarks);

if ($stmt->execute()) {
    // Get updated participants count
    $countStmt = $conn->prepare("SELECT COUNT(*) AS participants FROM attendance WHERE event_id = ?");
    $countStmt->bind_param("i", $event_id);
    $countStmt->execute();
    $result = $countStmt->get_result();
    $participants = $result->fetch_assoc()['participants'] ?? 0;

    echo json_encode([
        "status" => "success",
        "participants" => $participants
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "error" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
