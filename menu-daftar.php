<link rel="stylesheet" href="menudaftar.css">

<?php
# Memulakan fungsi session dan memanggil fail header.php
session_start();
include('header.php');
# Memanggil fail connection
include('connection.php');

$sql_kat    =   "select* from category";
$lak_kat    =   mysqli_query($condb, $sql_kat);
?>
<div class="main-menu-reg">
<div class="wrapper">
<!-- Bahagian Borang(form) Login -->
<form action = '' method = 'POST' enctype='multipart/form-data'>
    <h1>Menu Registration</h1>
    <div class="input-box">
        <input required type='text'  placeholder="Menu ID"   name='menu_id'><br>
    </div>
    <div class="input-box">
        <input required type='text'  placeholder="Menu Name"   name='menu_name'><br>
    </div>
    <div class="input-box">
        <input required type='text'  placeholder="Details"   name='details'><br>
    </div>
    <div class="input-box">
        <input required type='number'  placeholder="Price" name='price' step='0.01'><br>
    </div>
    
    <select name='category_id' class='select'>
                        <?php while($k = mysqli_fetch_array($lak_kat)): ?>
                        <option value = '<?= $k['category_id'] ?>'>
                            <?= $k['category_menu'] ?>
                        </option>
                        <?php endwhile; ?>
                    </select><br>
    
    Picture         <input  required type='file'   class="picture" name='picture'><br>
                    <button  required type='submit'  class="btn"  name='save'>Save</button> 
</div>
                        </div>
</form>

<?php
# Menyemak kewujudan data POST
if(!empty($_POST)){

    # Mengambil data daripada borang (form)
    $id_menu        =   $_POST['menu_id'];
    $nama_menu      =   $_POST['menu_name'];
    $harga          =   $_POST['price'];
    $id_kategori    =   $_POST['category_id'];
    $keterangan     =   $_POST['details'];

    # Mengambil data gambar
    $timestmp           =   date('Y-m-d-His');
    $nama_fail          =   basename($_FILES['picture']['name']);
    $format_gambar      =   pathinfo($nama_fail,PATHINFO_EXTENSION);
    $lokasi             =   $_FILES['picture']['tmp_name'];
    $nama_baru          =   $timestmp.".".$format_gambar;

    # Data validation : had atas
    if(!is_numeric($harga) and $harga > 0){
        die("<script>
                alert('Price Error');
                location.href='daftar-menu.php';
            </script>" );
    }
# Semak id_menu dah wujud atau belum
$sql_semak  =   "select menu_id from menu where menu_id = '$id_menu' ";
$laksana_semak  =   mysqli_query($condb,$sql_semak);
if(mysqli_num_rows($laksana_semak)==1){
    die("<script>
            alert('menu_id has been used. Please use a different menu_id.');
            location.href='menu-daftar.php';
        </script>" );
} 

# proses menyimpan data
$sql_simpan =   "insert into menu set
                    menu_id     = '$id_menu',
                    menu_name   = '$nama_menu',
                    category_id = '$id_kategori',
                    details     = '$keterangan',
                    price       = '$harga',
                    picture     = '$nama_baru'
                ";
$laksana    =   mysqli_query($condb,$sql_simpan);

# Pengujian proses menyimpan data 
if($laksana){
    #jika berjaya
    echo "  <script>
            alert('Registration Successful');
            location.href='menu-senarai.php';
            </script>";

    # muat naik gambar
    move_uploaded_file($lokasi,"gambar/".$nama_baru);

}else{
    #jika gagal papar punca error
    echo "<p style='color:red;'>Registration Unsuccessfuk</p>";
    echo $sql_simpan.mysqli_error($condb);
}
}
?>
<?php include('footer.php'); ?>