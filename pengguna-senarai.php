<link rel="stylesheet" href="buttonuserlist.css">

<?php 
# memulakan fungsi session
session_start();

#memanggil fail 
include('header.php');
include('connection.php');
include('kawalan-admin.php');
?>
<!-- Header bagi jadual untuk memaparkan senarai pengguna -->
<h3 align='center'>User List</h3>

<table align='center' width='100%' border='1' id='saiz'> 
    <tr bgcolor='cyan'>
        <td colspan='1'>
            <div class="wrapper">
            <form action='' method='POST' style="margin:0; padding:0;">
                <div class="input-box">
                    <input type='text'      name='name' placeholder='User Name Search'>
                </div>
                <button type='submit'  class='btn'  Name='Cari'>Search</button>
            </form>
            </div>
        </td>
        <td colspan='4' align='right'>
            | <a href='pengguna-upload.php'>Upload User Data</a> |
            <?php include('butang-saiz.php'); ?>
        </td>
    </tr>
    <tr bgcolor='yellow'> 
        <td width='35%'>Name</td> 
        <td width='15%'>Tel Num</td> 
        <td width='10%'>Password</td> 
        <td width='10%'>Rank</td> 
        <td width='20%'>Action</td>
    </tr> 

<?php 

# syarat tambahan yang akan dimasukkan dalam arahan(query) senarai pengguna
$tambahan="";
if(!empty($_POST['name']))
{
    $tambahan= " where customer.name like '%".$_POST['name']."%'";
}

# Mendapatkan data pengguna dari pangkalan data 
$arahan_papar="select* from customer $tambahan "; 
$laksana = mysqli_query($condb,$arahan_papar); 

# Mengambil data yang ditemui 
    while($m = mysqli_fetch_array($laksana)) 
    { 
    
        # memaparkan senarai nama dalam jadual 
        echo"<tr> 
        <td>".$m['name']."</td> 
        <td>".$m['tel_num']."</td> 
        <td>".$m['passkey']."</td>
        <td>".$m['rank']."</td>  ";
# memaparkan navigasi untuk kemaskini dan hapus data pengguna
echo"<td>
<a href='pengguna-kemaskini-borang.php?tel_num=".$m['tel_num']."' >Update</a>

<a href='pengguna-padam-proses.php?tel_num=".$m['tel_num']."' 
onClick=\"return confirm('Are you sure you want to dele this data?')\">Delete</a>

</td></tr>"; 

}

?> 
</table>
<?php include ('footer.php'); ?>