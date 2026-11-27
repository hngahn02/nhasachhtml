<?php
session_start();

if (isset($_GET['id'])) {
    $book_id = (int)$_GET['id'];
    $qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    if (isset($_SESSION['cart'][$book_id])) {
        $_SESSION['cart'][$book_id] += $qty;
    } else {
        $_SESSION['cart'][$book_id] = $qty;
    }
}

header("Location: cart.php");
exit();
?>