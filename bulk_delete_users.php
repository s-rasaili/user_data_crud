<?php
include('config.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the IDs to delete
$ids = isset($_POST['ids']) ? $_POST['ids'] : [];

if (empty($ids)) {
    echo json_encode(['status' => 'error', 'message' => 'No records selected']);
    exit;
}

// Convert array to comma-separated string for SQL IN clause
$idList = implode(',', array_map('intval', $ids));

// Delete multiple users
$sql = "DELETE FROM users WHERE id IN ($idList)";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['status' => 'success', 'message' => 'Records deleted successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error deleting records: ' . $conn->error]);
}

$conn->close();
?>
