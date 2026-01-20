<link rel="stylesheet" href="laporan.css">

<?php
# Memulakan fungsi session dan memanggil fail connection & header.php
session_start();
include('header.php');
include('connection.php');
include('kawalan-admin.php');

if(isset($_POST['tarikh_semasa'])){
    $tarikhsemasa = $_POST['tarikh_semasa'];
}else{
    $tarikhsemasa = date("Y-m-d");
}

# Dapatkan Senarai tarikh
$sqltarikh = "SELECT DATE(dates) AS dates, count(*) as bilangan
FROM receipt
GROUP BY DATE(dates)
ORDER BY DATE(dates) DESC";
$laktarikh = mysqli_query($condb,$sqltarikh);

# dapatkan semua senarai tempahan
$sql = "  
    SELECT*, (SELECT SUM(orders.quantity * menu.price)
    FROM orders, menu 
    WHERE orders.menu_id = menu.menu_id
    AND orders.receipt_num = receipt.receipt_num ) AS jum
    FROM receipt 
    WHERE dates like '%$tarikhsemasa%' 
    ORDER BY receipt.dates DESC
    ";
$laksql = mysqli_query($condb,$sql);
?>
<div class="wrapper">
<h3>Order Report</h3>
<form action='' method='POST'>
Choose a date
<select name='tarikh_semasa' class="select">
    <option value='<?= $tarikhsemasa ?>'>
    <?= date_format(date_create($tarikhsemasa),"d/m/Y"); ?></option>

    <option disabled >Pilih Tarikh Lain Di bawah</option>
    <?php while($mm = mysqli_fetch_array($laktarikh)): ?>
        <option value='<?= $mm['dates'] ?>'>
            <?= date_format(date_create($mm['dates']),"d/m/Y") ?>
        </option>
   <?php  endwhile; ?>
</select>
<button type='submit' class="btn" name='SHOW'>SHOW</button>
</form>
</div>

<!-- Memaparkan senarai tempahan berdasarkan tarikh -->
<table align='center' border='1' width='50%'>
    <tr bgcolor='cyan' align='center'>
        <td >Receipt Num</td>
        <td>Date</td>
        <td>Total<br>Payment (RM)</td>
    </tr>
<?php while($m = mysqli_fetch_array($laksql)){ ?>
    
    <tr align='center'>
        <td align='left'>
    
    <?php 
         echo "<b><u>".$m['receipt_num']."</u></b><br>";
    
         # mendapatkan data tempahan
         $sqlpaparmenu ="select* from orders, menu
         where orders.menu_id       = menu.menu_id
         and orders.receipt_num     = '".$m['receipt_num']."' ";

         $lakpaparmenu = mysqli_query($condb,$sqlpaparmenu);
    
         $menu="<br>";

         while($mm=mysqli_fetch_array($lakpaparmenu)){
         echo $mm['menu_name']." ( ".$mm['quantity']." X RM ".$mm['price'].")<br>";
    
         }
            ?></td>
            <td>
               
               <?php 
                    $tarikh=date_create($m['dates']);
                    echo "Date : ".date_format($tarikh,"d/m/Y")."<br>
                          time   : ".date_format($tarikh,"H:i:s") ;
               ?>
             
            </td>
            <td><?= $m['order_status']."<br><i>".$m['order_type']."</i>" ?></td>
            <td><?= $m['jum'] ?></td>
            <td>
            <?php
            if($m['order_status']=='DONE'){
                echo "&#9989;";
            }else {
                echo "<a href='tempah-siap.php?receipt_num=".$m['receipt_num']."'>&#10060;</a>";
            }
            ?>
            </td>
      </tr>
<?php } ?>