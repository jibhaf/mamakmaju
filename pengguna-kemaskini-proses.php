<?php
# memulakan fungsi session
session_start();

# memanggil fail kawalan-admin.php
include('kawalan-admin.php');

# menyemak kewujudan data POST
if(!empty($_POST))
{
    # memanggil fail connection.php
    include('connection.php');

    # pengesahan data (validation) notel pengguna
    if(strlen($_POST['tel_num']) < 10 or strlen($_POST['tel_num']) > 13)
    {
        die("<script>alert('tel_num error');
        window.history.back();</script>");
    }

    # arahan SQL (query) untuk kemaskini maklumat pengguna
    $arahan         =   "update customer set
    name            =   '".$_POST['name']."' ,
    tel_num         =   '".$_POST['tel_num']."' ,
    passkey         =   '".$_POST['passkey']."' ,
    rank            =   '".$_POST['rank']."'
    where       
    tel_num         =   '".$_GET['old_tel_num']."' ";

    # melaksana dan menyemak proses kemaskini
    if(mysqli_query($condb,$arahan))
    { 
        # kemaskini berjaya
        echo "<script>alert('Update Succuesful');
        window.location.href='pengguna-senarai.php';</script>";
        
    }
    else
    {
        # kemaskini gagal
        # die(mysqli_error($condb); echo $arahan;
        echo "<script>alert('Update Failed :(');
        window.history.back();</script>";
    }
}
else
{
    # jika data GET tidak wujud. kembali ke fail pengguna-senarai.php
    die("<script>alert('Please complete the data');
    window.location.href='pengguna-senarai.php';</script>");
}
?>