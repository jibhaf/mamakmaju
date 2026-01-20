<link rel="stylesheet" href="menu.css">
<?php


# memulakan fugsid session dan memanggil fail header.php
session_start();
include('header.php');
include('connection.php');
$tambahan="";


#mendapatkan data menu berdasarkan kategori yg dipilih
if(!empty($_GET['type'])){
    $tambahan = " where category_id= '".$_GET['type']."'";

}
$sql="select * from menu $tambahan order by category_id, menu_name ASC";
$laksana = mysqli_query($condb,$sql);

#mendapatkan data kategori
$sql_category = "select * from category";
$laksana_category = mysqli_query($condb,$sql_category);
?>

<div class="menubody">
<!-- memaparkan menu dlm bentuk jadual -->
 <div class="section1">
    <div class="text1">|MAMAK MAJU:</div>
    <div class="text2">|LITERAL MAMAK</div>
    <div class="text3">TECHNOLOGY.</div>
     <!--<img src='gambar/home.png' width='100%' />-->
 </div>
 
 <div style="height: 2000px" class="section2">
    <div class="sub_bar">
    <ul>   
    <li><a href='menu.php'>All</a></li>
            <?php while($mm = mysqli_fetch_array($laksana_category)){ ?>
               <li><a href='menu.php?type=<?= $mm['category_id'] ?>'>
                 <?= $mm['category_menu'] ?></a></li>   
        <?php } ?>
    </ul>
    </div>
    <table align='center' border='1' width='50%'>
        <?php
        if(mysqli_num_rows($laksana) != 0 ){
            while($m=mysqli_fetch_array($laksana)){ ?>
        <tr>
            <td width='30%'>
                <img src='gambar/<?= $m['picture'] ?>' width='100%'>
           </td>
           <td width='50%'>
               <b> <?= $m['menu_name'] ?> </b>
               <br>
                <?= $m['details'] ?>
            </td>
            <td width='20%'>
            
    <!-- butang tempahan -->
    <a href='tempah-tambah.php?page=menu&type=<?= $m['category_id'] ?>&menu_id=<?= $m['menu_id'] ?>'>Add To Cart</a>

           </td></tr>
         <?php } } else {
              echo " <tr> <td align='center'>
                     <p style='color:red;'> This menu is not registered<br>
                      Click menu list link above and register the menu for this category<br>
                      </p></td></tr>";
            } ?>
    </table>
</div>
</div>       
    