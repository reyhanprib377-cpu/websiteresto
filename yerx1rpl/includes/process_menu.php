<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action == 'add') {
        $name = trim($_POST['name']);
        $category = $_POST['category'];
        $price = $_POST['price'];
        $description = trim($_POST['description']);

        if (empty($name) || empty($price) || !is_numeric($price)) {
            echo "Nama dan harga wajib diisi, harga harus angka.";
            exit;
        }

        $sql = "INSERT INTO menus (name, category, price, description) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssds", $name, $category, $price, $description);
        if ($stmt->execute()) {
            header("Location: ../admin/menu_list_admin.php?msg=Menu berhasil ditambahkan");
        } else {
            echo "Error: " . $stmt->error;
        }
    } elseif ($action == 'edit') {
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $category = $_POST['category'];
        $price = $_POST['price'];
        $description = trim($_POST['description']);

        if (empty($name) || empty($price) || !is_numeric($price)) {
            echo "Nama dan harga wajib diisi, harga harus angka.";
            exit;
        }

        $sql = "UPDATE menus SET name=?, category=?, price=?, description=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdsi", $name, $category, $price, $description, $id);
        if ($stmt->execute()) {
            header("Location: ../admin/menu_list_admin.php?msg=Menu berhasil diupdate");
        } else {
            echo "Error: " . $stmt->error;
        }
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM menus WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: ../admin/menu_list_admin.php?msg=Menu berhasil dihapus");
    } else {
        echo "Error: " . $stmt->error;
    }
}

$conn->close();
?>
