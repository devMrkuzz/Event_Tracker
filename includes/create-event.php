<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $location = $conn->real_escape_string($_POST['location']);
    $event_date = $_POST['event_date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO events (title, location, event_date, status) 
            VALUES ('$title', '$location', '$event_date', '$status')";

    if ($conn->query($sql)) {
        header("Location: ../pages/admin-dashboard.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
    $startOfWeek = date('Y-m-d', strtotime('monday this week'));
    $endOfWeek = date('Y-m-d', strtotime('sunday this week'));

    // Query events this week
    $sql = "SELECT * FROM events WHERE event_date BETWEEN '$startOfWeek' AND '$endOfWeek' ORDER BY event_date ASC";
    $result = $conn->query($sql);
}
