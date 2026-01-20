<?php
# memulakan fungsi session
session_start();

# memanggil fail kawalan-admin.php
include('kawalan-admin.php');

# menyemak kewujudan data GET id_menu
if(!empty($_GET))
{
    # memanggil fail connection
    include('connection.php');

    # arahan SQL untuk memadam data pengguna berdasarkan id_menu yang dihantar
    $arahan     =   "delete from menu where menu_id='".$_GET['menu_id']."'";

    # melaksanakan arahan SQL padam data dan menguji proses padam data
    if(mysqli_query($condb,$arahan))
    {
        # jika data berjaya dipadam
        echo "<script>alert('Data wipe successful');
        window.location.href='menu-senarai.php';</script>";
    }
    else
    {
        # jika data gagal dipadam
        echo "<script>alert('Data wipe unsuccesful');
        window.location.href='menu-senarai.php';</script>";
    }
}
else
{
    # jika data GET tidak wujud (empty)
    die("<script>alert('Error! Access directly.');
    window.location.href='menu-senarai.php';</script>");
}
?>