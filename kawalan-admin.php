<?php
# Menyemak nilai pembolehubah session['tahap']
if(!empty($_SESSION['rank'])){
    if($_SESSION['rank'] != "ADMIN")
    {
        # jika nilainya tidak sama dengan admin
        die("<script>alert('Please login');
        window.location.href='logout.php';</script>");
    }
}else{
    # jika nilain session empty.
    die("<script>alert('Please login');
    window.location.href='logout.php';</script>");
}
?>