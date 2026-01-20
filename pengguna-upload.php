<link rel="stylesheet" href="pengguna-upload.css">

<?php 
# memulakan fungsi session
session_start();

# memanggil fail header, kawalan-admin 
include('header.php');
include('kawalan-admin.php');
?>
 
<!-- Tajuk Laman -->
<h3>Upload User Data (*.txt)</h3>

<!-- Borang untuk memuat naik fail -->
<form action='' method='POST' enctype='multipart/form-data'>

<div class="mainuserupload">
<div class="wrapper">
   <h1><b>Choose the .txt file to be uploaded</b></h1>
   <input       type='file'  class='special'  name='customer_data'>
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
    $namafailsementara=$_FILES["customer_data"]["tmp_name"];

    # mengambil nama fail
    $namafail=$_FILES['customer_data']['name'];

    # mengambil jenis fail
    $jenisfail=pathinfo($namafail,PATHINFO_EXTENSION);

    # menguji jenis fail dan sail fail 
    if($_FILES["customer_data"]["size"]>0 AND $jenisfail=="txt")
    {
        # membuka fail yang diambil
        $fail_data_pengguna=fopen($namafailsementara,"r");

        $bil =0;
# mendapatkan data dari fail baris demi baris
        while (!feof($fail_data_pengguna))
        {
            # mengambil data sebaris sahaja bg setiap pusingan 
            $ambilbarisdata = fgets($fail_data_pengguna);

            # memecahkan baris data mengikut tanda pipe
            $pecahkanbaris = explode("|",$ambilbarisdata);

            # selepas pecahan tadi akan diumpukan kepada 5
            list($notel,$nama,$katalaluan) = $pecahkanbaris;

        $pilih = mysqli_query($condb,"select* from customer where tel_num='".$notel."'");
        if(mysqli_num_rows($pilih)==1){
            echo "<script>
                alert ('Tel num $notel in data file already existed in the database. 
                       CHANGE THE TEL NUM IN TEXT FILE');
                    </script> ";

            } else {

                # arahan SQL untuk menyimpan data
                $arahan_sql_simpan="insert into customer 
                (tel_num, name, passkey, rank) values
                ('$notel','$nama','$katalaluan','ADMIN')";

                # memasukkan data kedalam jadual pengguna 
                $laksana_arahan_simpan=mysqli_query($condb, $arahan_sql_simpan);
                $bil++;
            }
        }
    # menutup fail txt yang dibuka
    fclose($fail_data_pengguna);
           
    echo"<script>
            alert('File data import completed. $bil data has been saved.');
            window.location.href='pengguna-senarai.php'; 
        </script>";   

    }
    else
    {
        # jika fail yang dimuat naik kosong atau tersalah format.
        echo "<script>alert('Only .txt file can be used.');</script>";
    }
}

?>