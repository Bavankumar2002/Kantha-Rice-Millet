<?php
require_once 'includes/db.php';

$sql = "CREATE TABLE IF NOT EXISTS product_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

if ($conn->query($sql)) {
    echo "Table 'product_views' created successfully.\n";
} else {
    echo "Error: " . $conn->error . "\n";
}
?>
