<?php
# memulakan fungsi session
session_start();

# memanggil fail kawalan-admin.php
include('kawalan-admin.php');

# menyemak kewujudan data GET notel pengguna
if(!empty($_GET))
{
    # memanggil fail connection
    include('connection.php');

    # arahan SQL untuk memadam data pengguna berdasarkan notel yang dihantar
    $arahan     =   "delete from customer where tel_num='".$_GET['tel_num']."'";

    # melaksanakan arahan SQL padam data dan menguji proses padam data
    if(mysqli_query($condb,$arahan))
    {
        # jika data berjaya dipadam
        echo "<script>alert('Data delete successful');
        window.location.href='pengguna-senarai.php';</script>";
    }
    else
    {
        # jika data gagal dipadam
 	 # die(mysqli_error($condb); echo $arahan;
        echo "<script>alert('Data delete unsuccessful');
        window.location.href='pengguna-senarai.php';</script>";
    }
}
else
{
    # jika data GET tidak wujud (empty)
    die("<script>alert('Error! Access directly');
    window.location.href='pengguna-senarai.php';</script>");
}
?>