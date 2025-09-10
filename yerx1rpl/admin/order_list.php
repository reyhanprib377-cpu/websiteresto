<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Daftar Pesanan</h1>
        <?php
        include '../includes/connection.php';
        $sql = "SELECT * FROM orders ORDER BY created_at DESC";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($order = $result->fetch_assoc()) {
                echo "<div class='card mb-3'>";
                echo "<div class='card-body'>";
                echo "<h5 class='card-title'>Pesanan #" . $order['id'] . "</h5>";
                echo "<p class='card-text'>Nama: " . htmlspecialchars($order['customer_name']) . "</p>";
                echo "<p class='card-text'>Meja: " . $order['table_number'] . "</p>";
                echo "<p class='card-text'>Total: Rp " . number_format($order['total_price'], 0, ',', '.') . "</p>";
                echo "<p class='card-text'>Waktu: " . $order['created_at'] . "</p>";
                echo "<h6>Detail Item:</h6>";
                echo "<ul>";
                $sql_items = "SELECT oi.quantity, oi.price, m.name FROM order_items oi JOIN menus m ON oi.menu_id = m.id WHERE oi.order_id = " . $order['id'];
                $result_items = $conn->query($sql_items);
                while ($item = $result_items->fetch_assoc()) {
                    echo "<li>" . htmlspecialchars($item['name']) . " - Qty: " . $item['quantity'] . " - Rp " . number_format($item['price'], 0, ',', '.') . "</li>";
                }
                echo "</ul>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p>Tidak ada pesanan.</p>";
        }
        $conn->close();
        ?>
        <a href="../public/menu_list.php" class="btn btn-secondary">Kembali ke Menu</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
