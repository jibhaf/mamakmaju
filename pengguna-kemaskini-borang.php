<link rel="stylesheet" href="pkb.css">

<?php 
# Memulakan fungsi session
session_start();

# Memanggil fail header dan fail kawalan-admin.php
include('header.php');
include('kawalan-admin.php');
include('connection.php');

# Menyemak kewujudan data GET. Jika data GET empty, buka fail pengguna-senarai.php
if(empty($_GET)) { 
    die("<script>window.location.href='pengguna-senarai.php';</script>"); 
} 

# Mendapatkan data daripada pangkalan data
$sql        =   "select* from customer where tel_num = '".$_GET['tel_num']."'";
$laksana    =   mysqli_query($condb, $sql);
$m          =   mysqli_fetch_array($laksana);
?>
<div class="mainpkb">
<div class="wrapper">

<form action='pengguna-kemaskini-proses.php?old_tel_num=<?= $_GET['tel_num'] ?>' method='POST'>
<!--title-->
<h1>Update User</h1>
<div class="input-box">
    <input  type='text' name='name' placeholder='Name' value='<?= $m['name'] ?>' required><br>
</div>
<div class="input-box">
    <input  type='text' name='tel_num' placeholder='Telephone Number' value='<?= $m['tel_num'] ?>' required><br>
</div>
<div class="input-box">
    <input  type='text' name='passkey' placeholder='Password' value='<?= $m['passkey'] ?>'  required><br>
</div>

<select class='select'  name='rank'><br>
<option name='RANK'>-- SELECT RANK--</option>
<option value='<?= $m['rank'] ?>'> <?= $m['rank'] ?></option>
<?php 

# Proses memaparkan senarai tahap dalam bentuk drop down list
$arahan_sql_tahap       =   "select rank from customer group by rank order by rank";
$laksana_arahan_tahap   =   mysqli_query($condb,$arahan_sql_tahap);

    while($n=mysqli_fetch_array($laksana_arahan_tahap))
    {
        if($n['rank'] != $m['rank']){
            echo "<option value='".$n['rank']."'>
                ".$n['rank']."
                </option>";
            }
    }
?>
</select> <br>

<button type='submit' class='btn' Name='Update'>Update</button>

</form>
</div>
</div>
<?php include ('footer.php'); ?>