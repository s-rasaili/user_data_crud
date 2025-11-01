<?php
include('config.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all users
$sql = "SELECT id, name, email, created_at FROM users ORDER BY id DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $counter = 1;
    while($row = $result->fetch_assoc()) {
        // Generate serial code with TEST prefix
        $serialCode = "TEST" . str_pad($counter, 4, "0", STR_PAD_LEFT);
        
        echo "<tr>";
        echo "<td><input type='checkbox' class='form-check-input user-checkbox' value='" . $row['id'] . "'></td>";
        echo "<td><strong>" . htmlspecialchars($serialCode) . "</strong></td>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . date('M d, Y H:i', strtotime($row['created_at'])) . "</td>";
        echo "<td style='text-align: center;'>";
        echo "<button class='btn-edit' data-id='" . $row['id'] . "' data-name='" . htmlspecialchars($row['name']) . "' data-email='" . htmlspecialchars($row['email']) . "'><i class='fas fa-edit'></i> Edit</button> ";
        echo "<button class='btn-delete' data-id='" . $row['id'] . "'><i class='fas fa-trash'></i> Delete</button>";
        echo "</td>";
        echo "</tr>";
        $counter++;
    }
} else {
    echo '<tr><td colspan="7" class="no-data">No users found</td></tr>';
}

$conn->close();
?>
