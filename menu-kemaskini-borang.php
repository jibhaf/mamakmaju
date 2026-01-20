<link rel="stylesheet" href="menudaftar.css">

<?php 
# Memulakan fungsi session
session_start();

# Memanggil fail header dan fail kawalan-admin.php
include('header.php');
include('kawalan-admin.php');
include('connection.php');

# Menyemak kewujudan data GET.
if(empty($_GET)) { 
    die("<script>window.location.href='menu-senarai.php';</script>"); 
}
# Mendapatkan maklumat menu
$sql_menu       =   "select* from menu, category where
                    menu.category_id = category.category_id
                    and menu.menu_id = '".$_GET['menu_id']."'";
$lak_menu       =   mysqli_query($condb,$sql_menu);
$m              =   mysqli_fetch_array($lak_menu);

# mendapatkan data kategori
$sql_kat    =   "select* from category";
$lak_kat    =   mysqli_query($condb, $sql_kat);
?>

<div class="main-menu-reg">
<div class="wrapper">
<form enctype="multipart/form-data" method='POST' 
action='menu-kemaskini-proses.php?menu_id=<?= $_GET['menu_id'] ?>' >
<h1>Update Menu</h1>
<div class="input-box">
    <input required type='text'   placeholder='Menu Name'  name='menu_name' value='<?= $m['menu_name'] ?>'><br>
</div> 
<div class="input-box">
    <input required type='text'   placeholder='Details'  name='details' value='<?= $m['details'] ?>'><br>
</div> 
<div class="input-box">
    <input required type='number' placeholder='Price'  name='price' step='0.01' value='<?= $m['price']?>'><br>
</div> 
<select name='category_id' class='select'>
<option value ='<?= $m['category_id'] ?>'> <?= $m['category_menu'] ?></option>

    <?php while($k = mysqli_fetch_array($lak_kat)):
        if($k['category_id'] != $m['category_id']): ?>
            <option value='<?= $k['category_id'] ?>'>
            <?= $k['category_menu'] ?>
            </option>

    <?php endif; endwhile; ?>
</select><br>

Picture          
<input  type='file'     name='picture'><br>

<button type='submit' class='btn' name='Update'>Update</button>

</form>
</div>
</div>

<?php include ('footer.php'); ?>