

<!DOCTYPE html>
<html>

    <head>
        <title class="webname">Mamak Maju</title>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="header.css">
    </head>
    <body>

<nav>
<?php
#papar bilangan pada cart
if(isset($_SESSION['orders'])){
    $bil = "<span style='color:white;'>[".count($_SESSION['orders'])."]</span>";
} else  { $bil = ""; } ?>

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<?php if (!empty($_SESSION['rank'])){ ?>
    <!-- Menu admin: dipaparkan sekiranyan admin telah login -->
        <?php if ($_SESSION['rank'] == "ADMIN"){ ?>
            <div class="menu_bar">
            <!-- Tajuk sistem. Akan dipaparkan di antara muka -->
            <h1 class="logo">Mamak<span><a href='menu.php'>Moden.com</a></span></h1>
        
            <ul>
                <li><a href='menu.php'>Menu</a></li>
                </li>
                <li><a href='tempah-cart.php'>Cart<?= $bil ?></a></li>
                <li><a href='tempah-sejarah.php'>Order History</a></li>
                <li>
                  <a href='#'>Admin Controls <i class='bx  bx-arrow-big-down-line'  ></i></a>
                  <div class="dropdown">
                    <ul>
                            <li><a href='pengguna-senarai.php'>User List</a>
                            <li><a href='menu-senarai.php'>Menu List</a>
                            <li><a href='laporan.php'>Report</a>
                    </ul>
                  </div>
                </li>
                <li><a href='logout.php'>Logout</a></li>
            </ul>
            </div>
            
            
        <?php } elseif ($_SESSION['rank'] == "PEMBELI"){ ?>
            <div class="menu_bar">
            <!-- Tajuk sistem. Akan dipaparkan di antara muka -->
            <h1 class="logo">Mamak<span><a href='menu.php'>Moden.com</a></span></h1>
            
                <ul>
            <!-- Menu pembeli : dipaparkan sekiranya pembeli telah login --> 
                <li><a href='menu.php'>Menu</a></li>
                <li><a href='tempah-cart.php'>Carts<?= $bil ?></a></li>
                <li><a href='tempah-sejarah.php'>Order History</a></li>
                <li><a href='logout.php'>Logout</a></li>
                </ul>
            </div>
            <?php } ?>
        
        <?php } else { ?>
            <div class="menu_bar">
            <!-- Tajuk sistem. Akan dipaparkan di antara muka -->
            <h1 class="logo">Mamak<span>Moden.com</span></h1>
            <ul>
            <!-- Menu utama : jika pembeli/admin tak login -->
                <li><a href='index.php'>Main Menu</a></li>
                <li><a href='login.php'>Log In</a></li>
                <li><a href='signup.php'>Sign Up</a></li>
            </ul>
            </div>
        <?php } ?>  
</nav>
<article align='center'>
