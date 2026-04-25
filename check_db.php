<?php
require_once 'includes/db.php';
$res = $conn->query("DESCRIBE contact_messages");
while ($row = $res->fetch_assoc()) {
    echo "Field: " . $row['Field'] . " | Type: " . $row['Type'] . "\n";
}
?>
