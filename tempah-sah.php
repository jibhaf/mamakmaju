<?php
#memulakan fungsi session dan memanggil fail header.php
session_start();
include('header.php');
include('connection.php');

if(!isset($_SESSION['orders'])){
    die("<script>
        alert('Your cart is empty.');
        window.location.href='menu.php';
    </script>");
} else {
    # dapatkan bilangan setiap elemen
    $frekuensi = array_count_values($_SESSION['orders']);

    # filter elemen yg munucl lebih drpd 1 kali
    $sama = array_filter($frekuensi, function($count) {
        return $count >= 1;
    });

    #menjana no resit (gabung 3 digit notel + tarikh masa)
    $receipt_num = substr($_SESSION['tel_num'],0,3).date("jnyHis");

    #memasukkan data ke dlm jadual resit
    $sqlresit = "insert into receipt
    (receipt_num, tel_num, order_type, order_status)
    values
    ('$receipt_num', '".$_SESSION['tel_num']."','".$_POST['order_type']."','Processing...') ";
    $lakresit = mysqli_query($condb, $sqlresit);

    #mendapatkan data menu dan menyimpankannya dalam jadual tempahan
    foreach($sama as $key => $bil) {
        $sqlcari    =   "select* from menu where menu_id = '$key'";
        $lak        =   mysqli_query($condb,$sqlcari);
        $m          =   mysqli_fetch_array($lak);

        $sqltempah  =   "insert into orders set
                        receipt_num         =   '$receipt_num',
                        menu_id             =   '$key',
                        original_price      =   '".$m['price']."',
                        quantity            =   '$bil' ";
        $laktempah  =   mysqli_query($condb, $sqltempah);
    }
#memadam nilai pemboleh ubah session
unset($_SESSION['orders']);

echo "<script>alert('Order Completed');
window.location.href='tempah-resit.php?receipt_num=$receipt_num';
</script>";
   
}

?>