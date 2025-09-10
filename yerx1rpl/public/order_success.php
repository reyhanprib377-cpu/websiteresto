<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pesanan Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h1>Pesanan Berhasil</h1>
        <?php
        if (isset($_GET['order_id'])) {
            $order_id = $_GET['order_id'];
            include '../includes/connection.php';

            $sql_order = "SELECT * FROM orders WHERE id=?";
            $stmt_order = $conn->prepare($sql_order);
            $stmt_order->bind_param("i", $order_id);
            $stmt_order->execute();
            $result_order = $stmt_order->get_result();

            if ($result_order->num_rows > 0) {
                $order = $result_order->fetch_assoc();

                $sql_items = "SELECT oi.quantity, oi.price, m.name FROM order_items oi JOIN menus m ON oi.menu_id = m.id WHERE oi.order_id=?";
                $stmt_items = $conn->prepare($sql_items);
                $stmt_items->bind_param("i", $order_id);
                $stmt_items->execute();
                $result_items = $stmt_items->get_result();
                ?>
                <div class="card">
                    <div class="card-body">
                        <p><strong>Nama Pelanggan:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                        <p><strong>Nomor Meja:</strong> <?php echo $order['table_number']; ?></p>
                        <p><strong>Total Harga:</strong> Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></p>
                        <h5>Detail Pesanan:</h5>
                        <ul>
                            <?php
                            while ($item = $result_items->fetch_assoc()) {
                                echo "<li>" . htmlspecialchars($item['name']) . " - Jumlah: " . $item['quantity'] . " - Harga: Rp " . number_format($item['price'], 0, ',', '.') . "</li>";
                            }
                            ?>
                        </ul>
                        <a href="menu_list.php" class="btn btn-primary">Kembali ke Daftar Menu</a>
                    </div>
                </div>
                <?php
            } else {
                echo "<p>Pesanan tidak ditemukan.</p>";
            }
            $conn->close();
        } else {
            echo "<p>ID pesanan tidak diberikan.</p>";
        }
        ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
