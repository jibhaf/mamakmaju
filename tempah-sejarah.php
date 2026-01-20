<?php
#memulakan fungsi session, memanggil fail header.php dan conection.php
session_start();
include('header.php');
include('connection.php');
$menu = "<br>";

# mendapatkan semua data tempahan pengguna yg ada
$sql = "SELECT *,
(SELECT SUM(orders.quantity * orders.original_price)  from orders
WHERE orders.receipt_num=receipt.receipt_num) AS jum
FROM receipt
WHERE tel_num = '".$_SESSION['tel_num']."'
ORDER BY receipt.dates DESC";
$laksql = mysqli_query($condb,$sql);

#jika terdapat get[noresit] di url
if(isset($_GET['receipt_num'])):
    #dapatkan menu yg telah ditempah
    $sqlpaparmenu ="select* from orders, menu
    where orders.menu_id = menu.menu_id
    and orders.receipt_num = '".$_GET['receipt_num']."' ";
    $lakpaparmenu = mysqli_query($condb, $sqlpaparmenu);
    $menu = "<br>";
while($mm=mysqli_fetch_array($lakpaparmenu)):
$menu=$menu.$mm['menu_name']." (".$mm['quantity']." X RM ".$mm['original_price']." )<br>";
endwhile;
endif;
?>

<div class="table">
<!-- memaparkan sejarah indidvidu -->
<h3> Order History </h3>
<?php if(mysqli_num_rows($laksql) > 0 ){ ?>
<table align='center' border='1' width='50%'>
    <tr bgcolor='cyan' align='center'>
        <td>Receipt Number</td>
        <td>Date</td>
        <td>Order<br>Status</td>
        <td>Total<br>Payment</td>
    </tr>
<?php while($m = mysqli_fetch_array($laksql)){ ?>

    <tr align='center'>
        <td align='left'>
        <?php
echo"<a href='tempah-sejarah.php?receipt_num=".$m['receipt_num']."'>".$m['receipt_num']."</a>";
        if(isset($_GET['receipt_num']) and $m['receipt_num']==$_GET['receipt_num']) echo $menu;
        ?></td>
        <td><?php
                $tarikh=date_create($m['dates']);
                echo "Date : ".
                              date_format($tarikh,"d,m,Y")." <br>
                      Time :".date_format($tarikh,"H:i:s");
        ?></td>
        <td><?= $m['order_status']."<br><i>".$m['order_type']."</i>" ?></td>
        <td><?= $m['jum']?></td>
</tr>
<?php }} else {echo "<p align='center'>No Order History</p>"; }  ?>
</table>
</div>