<?php
#memulakan session
session_start();

# mencari id menu pada tatasusunan SESSION['order']
$key = array_search($_GET['menu_id'], $_SESSION['orders']);

# jika ada, buang id menu tersebut menggunakan unset
if ($key !== false) {
    unset($_SESSION['orders'][$key]);
}
#menyusun semula indeks elemen dalam tatasusunan SESSION['orders']
$_SESSION['orders'] = array_values($_SESSION['orders']);

echo"<script>window.location.href='tempah-cart.php';</script>";
?>