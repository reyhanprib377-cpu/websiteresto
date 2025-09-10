<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Daftar Menu Restoran</h1>
        <a href="order_form.php" class="btn btn-primary mb-3">Buat Pesanan</a>
        <div class="row">
            <?php
            include '../includes/connection.php';
            $sql = "SELECT * FROM menus ORDER BY category, name";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='col-md-4 mb-4'>";
                    echo "<div class='card'>";
                    echo "<div class='card-body'>";
                    echo "<h5 class='card-title'>" . $row['name'] . "</h5>";
                    echo "<p class='card-text'>Kategori: " . $row['category'] . "</p>";
                    echo "<p class='card-text'>Harga: Rp " . number_format($row['price'], 0, ',', '.') . "</p>";
                    echo "<p class='card-text'>" . $row['description'] . "</p>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p>Tidak ada menu tersedia.</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
