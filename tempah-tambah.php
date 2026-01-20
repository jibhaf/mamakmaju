<?php
# memulakan session
session_start();

# mengisytihar tatasusun session['orders'] jika belum lagi
if(!isset($_SESSION['orders'])){
    $_SESSION['orders']=array();
}

# menambah elemen ke dalam session['orders']
array_push($_SESSION['orders'],$_GET['menu_id']);
if($_GET['page']=="menu"){
    echo"<script>window.location.href='menu.php?jenis=".$_GET['type']."';</script>";
} else {
    echo"<script>window.location.href='tempah-cart.php';</script>";
}

?>