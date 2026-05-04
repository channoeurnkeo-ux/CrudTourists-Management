<?php
// create-table-tourists.php
include 'connect-database.php';

$createTableSQL = "CREATE TABLE IF NOT EXISTS tourists (
    tourist_id INT AUTO_INCREMENT PRIMARY KEY,
    tourist_name VARCHAR(100) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    country VARCHAR(255) NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($createTableSQL) === TRUE) {
    echo "Table 'Tourists' created successfully!";
} else {
    echo "Error creating table: " . $conn->error . "!";
}

$conn->close();
?>