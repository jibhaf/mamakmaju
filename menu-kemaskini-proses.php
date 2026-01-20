<?php
# Memulakan fungsi session
session_start();
include('connection.php');
include('kawalan-admin.php');

# Menyemak kewujudan data POST
if(!empty($_POST)){

    # Mengambil data daripada borang (form)
    $id_menu        =   $_GET['menu_id'];
    $nama_menu      =   $_POST['menu_name'];
    $keterangan     =   $_POST['details'];
    $id_kategori    =   $_POST['category_id'];
    $harga          =   $_POST['price'];
    $tambahan       =   '';

    # Dapatkan data gambar
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === 0) {
        $timestmp           =   date('Y-m-d-His');
        $nama_fail          =   $_FILES['picture']['name'];
        $lokasi             =   $_FILES['picture']['tmp_name'];
        $format_gambar      =   pathinfo($nama_fail,PATHINFO_EXTENSION);
        $nama_baru          =   $timestmp.".".$format_gambar;
        $tambahan 	      =   $tambahan."picture = '".$nama_baru."',";
        move_uploaded_file($lokasi,"gambar/".$nama_baru);
    } 

    # Data validation : had atas
    if(!is_numeric($harga) and $harga > 0){
        die("<script>
                alert('Price error');
                location.href='daftar-menu.php';
            </script>" );
    }
    
    # proses kemaskini data
    $sql_kemaskini  =   "update menu set
                        $tambahan
                        menu_name       = '$nama_menu',
                        category_id     = '$id_kategori',   
                        details         = '$keterangan',   
                        price           = '$harga'         
                        where
                        menu_id         =  '$id_menu' ";
    $laksana        =   mysqli_query($condb,$sql_kemaskini);

    # Pengujian proses menyimpan data 
    if($laksana){
        #jika berjaya
        echo "  <script>
                alert('Update Successful');
                location.href='menu-senarai.php';
                </script>";  
    }else{
        #jika gagal papar punca error
        echo "<p style='color:red;'>Update Unsuccessful</p>";
        echo $sql_kemaskini.mysqli_error($condb);
    }
} ?>