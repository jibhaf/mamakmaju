<link rel="stylesheet" href="buttonuserlist.css">

<?php 
# memulakan fungsi session
session_start();

#memanggil fail header.php, connection.php dan kawalan-admin.php
include('header.php');
include('connection.php');
include('kawalan-admin.php');

# syarat tambahan yang akan dimasukkan dalam arahan(query) senarai pengguna
$tambahan="";
if(!empty($_POST['menu_name']))
{
    $tambahan= " where menu_name like '%".$_POST['menu_name']."%'";
}

# arahan query untuk mencari senarai nama pengguna 
$arahan_papar="select* from menu 
$tambahan order by  menu_name "; 

# laksanakan arahan mencari data pengguna 
$laksana = mysqli_query($condb,$arahan_papar); 

?>
<!-- Header bagi jadual untuk memaparkan senarai pengguna -->
<h3 align='center'>Senarai Menu</h3>

<table align='center' width='100%' border='1' id='saiz'> 
    <tr bgcolor='cyan'>
        <td colspan='2'>
            <div class="wrapper">
            <form action='' method='POST' style="margin:0; padding:0;">
                <div class="input-box">
                    <input type='text'      name='menu_name' placeholder='Menu Search'>
                </div>
                <button type='submit'  class='btn'  name='Search'>Search</button>
            </form>
            </div>
        </td>
        <td colspan='4' align='left'>
            | <a href='menu-daftar.php'>Register New Menu</a> |<br>
            | <a href='menu-upload.php'>Upload New Menu</a> |
            <?php include('butang-saiz.php'); ?>
        </td>
    </tr>
    <tr bgcolor='yellow'> 
        <td width='15%'></td> 
        <td width='35%'>Menu</td> 
        <td width='10%'>Price (RM)</td>   
        <td width='20%'>Action</td>
    </tr>
<?php 
# Mengambil data yang ditemui 
    while($m = mysqli_fetch_array($laksana)) 
    {
        # memaparkan senarai nama dalam jadual 
        echo"<tr> 
        <td><img src='gambar/".$m['picture']."' width='50%'></td> 
        <td>".$m['menu_name']."</td> 
        <td align='center'>".$m['price']."</td>
        ";
        # memaparkan navigasi untuk kemaskini dan hapus data pengguna
        echo"<td align='center'>
        <a href='menu-kemaskini-borang.php?menu_id=".$m['menu_id']."'>Update</a>

        <a href='menu-padam-proses.php?menu_id=".$m['menu_id']."' 
        onClick=\"return confirm('Are you sure you want to delete?')\">
        Delete</a>

        </td>
        </tr>"; 
    }
?> 
</table>
<?php include ('footer.php'); ?>