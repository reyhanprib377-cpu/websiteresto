<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = trim($_POST['customer_name']);
    $table_number = $_POST['table_number'];
    $menus = $_POST['menus'] ?? [];
    $quantities = $_POST['quantities'] ?? [];

    // Validasi
    if (empty($customer_name)) {
        echo "Nama pelanggan wajib diisi.";
        exit;
    }
    if (!is_numeric($table_number) || $table_number <= 0) {
        echo "Nomor meja harus angka positif.";
        exit;
    }
    if (empty($menus)) {
        echo "Pilih minimal 1 menu.";
        exit;
    }

    $total = 0;
    $order_items = [];
    foreach ($menus as $index => $menu_id) {
        $quantity = (int)$quantities[$index];
        if ($quantity > 0) {
            // Get price
            $sql = "SELECT price FROM menus WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $menu_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $price = $row['price'];
                $total += $quantity * $price;
                $order_items[] = ['menu_id' => $menu_id, 'quantity' => $quantity, 'price' => $price];
            }
        }
    }

    if ($total == 0) {
        echo "Total pesanan harus lebih dari 0.";
        exit;
    }

    // Insert order
    $sql_order = "INSERT INTO orders (customer_name, table_number, total_price) VALUES (?, ?, ?)";
    $stmt_order = $conn->prepare($sql_order);
    $stmt_order->bind_param("sid", $customer_name, $table_number, $total);
    if ($stmt_order->execute()) {
        $order_id = $stmt_order->insert_id;
        // Insert items
        foreach ($order_items as $item) {
            $sql_item = "INSERT INTO order_items (order_id, menu_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt_item = $conn->prepare($sql_item);
            $stmt_item->bind_param("iiid", $order_id, $item['menu_id'], $item['quantity'], $item['price']);
            $stmt_item->execute();
        }
        header("Location: ../public/order_success.php?order_id=" . $order_id);
    } else {
        echo "Error: " . $stmt_order->error;
    }
}

$conn->close();
?>
