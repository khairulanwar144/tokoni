<?php
session_start();
include "koneksi.php";

header('Content-Type: application/json');

if (!isset($_POST['id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$id = intval($_POST['id']);
$stmt = $conn->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produkItem = $stmt->get_result()->fetch_assoc();

if ($produkItem) {
    $_SESSION['cart'][$id] = $produkItem;
    echo json_encode([
        'success' => true,
        'jumlah' => count($_SESSION['cart'])
    ]);
} else {
    echo json_encode(['success' => false]);
}
