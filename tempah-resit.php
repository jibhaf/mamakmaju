<?php
#memulakan fungsi session
session_start();

# memanggil fail header.phph dan connection.php
include('header.php');
include('connection.php');
$jumlah_harga = 0 ;

#mendapatkan data tempahan
$sql_pilih = "select* from orders, menu, receipt where
                orders.receipt_num   =   receipt.receipt_num
            AND orders.menu_id       =  menu.menu_id
            AND orders.receipt_num   =  '".$_GET['receipt_num']."' ";
$laksana = mysqli_query($condb,$sql_pilih);
?>

<!-- memaparkan data tempahan pada resit -->
<h3> Order Receipt #<?= $_GET['receipt_num'] ?> </h3>

<table id= 'saiz' align='center' border='1' width='50%'>
    <tr>
        <td colspan = '4'><?php include('butang-saiz.php'); ?></td>
    </tr>
    <tr align='center' bgcolor='#f4f87e'>
        <td>Menu</td>
        <td>Quantity</td>
        <td>Price<br>Perunit</td>
        <td>Total Price</td>
    </tr>

    <?php while($m=mysqli_fetch_array($laksana)) { ?>
    <tr>
    <td>                <?= $m['menu_name'] ?></td>
    <td align='center'> <?= $m['quantity'] ?></td>
    <td align='right'>  <?= $m['original_price'] ?></td>
    <td align='right'>
        <?php
        $harga = $m['quantity'] * $m['original_price'];
        $jumlah_harga = $jumlah_harga + $harga;
        echo number_format($harga,2);
    ?>
    </td>
    </tr>
<?php } ?>
<tr align='right' bgcolor='#f4f87e'>
    <td colspan='3' >Total Payment (RM) </td>
    <td><?= number_format($jumlah_harga,2); ?></td>
</tr>
</table>