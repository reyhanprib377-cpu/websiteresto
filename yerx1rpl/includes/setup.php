<?php
include 'connection.php';

$sql_menus = "CREATE TABLE IF NOT EXISTS menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('Makanan', 'Minuman') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT
)";

$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    table_number INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_order_items = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (menu_id) REFERENCES menus(id)
)";

if ($conn->query($sql_menus) === TRUE) {
    echo "Table menus created successfully<br>";
} else {
    echo "Error creating table menus: " . $conn->error . "<br>";
}

if ($conn->query($sql_orders) === TRUE) {
    echo "Table orders created successfully<br>";
} else {
    echo "Error creating table orders: " . $conn->error . "<br>";
}

if ($conn->query($sql_order_items) === TRUE) {
    echo "Table order_items created successfully<br>";
} else {
    echo "Error creating table order_items: " . $conn->error . "<br>";
}

$conn->close();
?>
