<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Buat Pesanan</h1>
        <form action="../includes/process_order.php" method="post">
            <div class="mb-3">
                <label for="customer_name" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control" id="customer_name" name="customer_name" required>
            </div>
            <div class="mb-3">
                <label for="table_number" class="form-label">Nomor Meja</label>
                <input type="number" class="form-control" id="table_number" name="table_number" required>
            </div>
            <h3>Pilih Menu</h3>
            <?php
            include '../includes/connection.php';
            $sql = "SELECT * FROM menus ORDER BY category, name";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='form-check'>";
                    echo "<input class='form-check-input' type='checkbox' name='menus[]' value='" . $row['id'] . "' id='menu_" . $row['id'] . "'>";
                    echo "<label class='form-check-label' for='menu_" . $row['id'] . "'>";
                    echo $row['name'] . " - Rp " . number_format($row['price'], 0, ',', '.') . " (" . $row['category'] . ")";
                    echo "</label>";
                    echo "<input type='number' class='form-control mt-1' name='quantities[]' id='quantity_" . $row['id'] . "' value='0' min='0' data-price='" . $row['price'] . "' disabled>";
                    echo "</div>";
                }
            } else {
                echo "<p>Tidak ada menu tersedia.</p>";
            }
            $conn->close();
            ?>
            <div class="mt-3">
                <strong>Total: <span id="total">Rp 0</span></strong>
            </div>
            <button type="submit" class="btn btn-success mt-3">Pesan</button>
            <a href="menu_list.php" class="btn btn-secondary mt-3">Kembali</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/order.js"></script>
</body>
</html>
