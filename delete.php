<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=" . urlencode("ID kategori tidak valid"));
    exit();
}

$id_kategori = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT nama_kategori FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id_kategori);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    closeConnection();
    header("Location: index.php?error=" . urlencode("Data kategori tidak ditemukan"));
    exit();
}

$data = $result->fetch_assoc();
$nama_kategori = $data['nama_kategori'];
$stmt->close();

$stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id_kategori);

if ($stmt->execute()) {
    $stmt->close();
    closeConnection();
    header("Location: index.php?success=" . urlencode("Data kategori '$nama_kategori' berhasil dihapus"));
    exit();
} else {
    $stmt->close();
    closeConnection();
    header("Location: index.php?error=" . urlencode("Data gagal dihapus"));
    exit();
}
?>