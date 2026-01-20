<link rel="stylesheet" href="pengguna-upload.css">

<?php 
# memulakan fungsi session & fail header
session_start();
include('header.php');
include('kawalan-admin.php');
?>
 
<!-- Tajuk Laman -->
<h3>Upload Menu Data (*.txt)</h3>

<!-- Borang untuk memuat naik fail -->
<form action='' method='POST' enctype='multipart/form-data'>

<div class="mainuserupload">
<div class="wrapper">
   <h1><b>Choose the .txt file you want to upload</b></h1>
   <input       type='file'   class='special'  name='data'>
   <button      type='submit' class='btn'  name='upload'>Upload</button>
</div>
</div>
</form>
<?php include ('footer.php'); ?>

<!-- Bahagian Memproses Data yang dimuat naik -->
<?PHP
# data validation : menyemak kewujudan data dari borang
if (isset($_POST['upload']))
{
    # memanggil fail connection
    include ('connection.php');

    # mengambil nama sementara fail
    $namafailsementara  =   $_FILES['data']['tmp_name'];
    $namafail           =   $_FILES['data']['name'];
    $jenisfail          =   $_FILES['data']['type'];

    # menguji jenis fail dan sail fail 
    if($_FILES["data"]["size"]>0 AND $jenisfail=="text/plain")
    {
        # membuka fail yang diambil
        $fail_data=fopen($namafailsementara,"r");

        $bil =0;

        # mendapatkan data dari fail baris demi baris
        while (!feof($fail_data))
        {
            # mengambil data sebaris sahaja bg setiap pusingan 
            $ambilbarisdata = fgets($fail_data);

            # memecahkan baris data mengikut tanda pipe
            $data = explode("|" , $ambilbarisdata);

            # Umpukkan data yang dipecahkan
            $id_menu        = trim($data[0]);
            $nama_menu      = trim($data[1]);
            $id_kategori    = trim($data[2]);
            $keterangan     = trim($data[3]);
            $harga          = trim($data[4]);
# semak jika id menu telah ada dalam  pangkalan data
$pilih = mysqli_query($condb,"select* from menu where menu_id='".$id_menu."'");
if(mysqli_num_rows($pilih)==1){
    echo "<script>
            alert ('menu_id $id_menu in text file has already existed in database. CHANGE menu_id IN TXT FILE');
        </script> ";
} else {
    
    # arahan SQL untuk menyimpan data
    $sql_simpan =   "insert into menu set
            menu_id     = '$id_menu',
            menu_name   = '$nama_menu',
            category_id = '$id_kategori',
            details     = '$keterangan',
            price       = '$harga'
        ";

    # memasukkan data kedalam jadual pengguna 
    $laksana_arahan_simpan=mysqli_query($condb, $sql_simpan);
    $bil++;
   
}
}
    # menutup fail txt yang dibuka
    fclose($fail_data);
           
     echo"<script>
        alert('Complete. $bil data saved. UPDATE MENU AND UPLOAD PICTURE');
        window.location.href='menu-senarai.php'; 
         </script>";   
    }
    else
    {
        # jika fail yang dimuat naik kosong atau tersalah format.
        echo "<script>alert('Only .txt file can be used');</script>";
    }
}

?>