<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    echo json_encode(array_values($_SESSION['cart']));
} else {
    echo json_encode([]);
}
