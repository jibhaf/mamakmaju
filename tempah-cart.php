<link rel="stylesheet" href="cartbutton.css">

<?php
# memulakan fungsii session dan memanggil fail header.php
session_start();
include('header.php');
include('connection.php');
$jumlah_harga = 0 ;

# menyemak jika tatasusunan order kosong
if(!isset($_SESSION['orders'])or count($_SESSION['orders'])==0){
    die("<script>
            alert('Your cart is empty');
            window.location.href='menu.php';
        </script>");
} else {

# dapatkan bilangan setiap elemen
$bilangan = array_count_values($_SESSION['orders']);

# filter elemen yang muncul lebih dari satu kali
$sama = array_filter($bilangan, function($count) {
    return $count >= 1;
});
# memaparan menu yg ditempah
echo"<table align='center' border='1' width='50%'>
    <tr bgcolor='cyan' align='center'>
        <td>Menu</td>
        <td>Quantity</td>
        <td>Price<br>seunit</td>
        <td>Price</td>
    </tr>";

    foreach($sama as $key => $bil) {
        $sql = "select* from menu where menu_id = '$key'";
        $lak = mysqli_query($condb,$sql);
        $m=mysqli_fetch_array($lak);
?>
    <tr>
        <td><?= $m['menu_name'] ?></td>
        <td align='center'>
            <!-- butang menambah bilangan menu -->
             <a href = 'tempah-tambah.php?page=cart&menu_id=<?= $m['menu_id'] ?>'>
            [+]</a>

            <?= $bil ?>

            <!-- butang membuang bilangan menu -->
            <a href = 'tempah-padam.php?menu_id=<?= $m['menu_id'] ?>'>
            [-]</a>

        </td>
        <td align='right'><?= $m['price'] ?></td>
        <td align='right'><?php
        $harga = $bil * $m['price'];
        $jumlah_harga = $jumlah_harga + $harga;
        echo number_format($harga,2) ?></td>
    </tr>
<?php   }
# memaparkan jenis tempahan
echo "<tr align='right' bgcolor='yellow'>
        <td colspan='3' >Total Payment (RM) </td>
        <td >".number_format($jumlah_harga,2)."</td>
    </tr>" ;
echo "</table>";
?> <br>
<form action='tempah-sah.php' method='POST'>
<table align='center' border='1' width='50%'>
<tr>
    <td>Order Type</td>
    <td>
        <select name='order_type' class='select'>
            <option>TAKE AWAY</option>
            <?php
                for($i=1; $i<=10; $i++){
                    echo "<option>Meja $i </option>";
                } ?>
        </select>
    </td>
</tr>
<tr>
    <td>Confirm Order</td>
    <td><input type='submit' class='btn' value='Confirm Order'></td>
</tr>
</table>
            </form>

<?php } ?>