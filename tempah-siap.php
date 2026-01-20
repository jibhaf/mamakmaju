<?php
# Memulakan fungsi session
session_start();
include('connection.php');

# mengambil data GET
$receipt_num = $_GET['receipt_num'];

# Menukar status tempahan siap
$sql    =   "update receipt set order_status ='DONE' where receipt_num = '$receipt_num'";
$lak    =   mysqli_query($condb, $sql);

# Menyemak proses menukar statsus tempahan
if(mysqli_affected_rows($condb) ==1){
    die("<script>
         alert('Update Succesful');
         window.location.href='laporan.php';
         </script>");
}else{
    die("<script>
         alert('Update Unsuccessful');
         window.location.href='laporan.php';
         </script>");
}
?>