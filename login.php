<link rel="stylesheet" href="login.css">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>


<?php
# memulakan fungsi session & memanggil fail header.php
session_start();
include('header.php');
?>  
<div class="mainlogin">
<div class="wrapper">
    <!-- bahagian borang login -->
    <form action = '' method = 'POST'>
        <h1> Login</h1>
        <div class="input-box">   
            <input type='text' placeholder="Telephone Number" name='tel_num' ><i class='bx  bx-phone'  ></i> <br>
        </div> 
        <div class="input-box"> 
            <input type='password' placeholder="Password" name='passkey' ><i class='bx  bx-lock'  ></i> <br>
        </div>

        <div class="remember-forgot">
            <label><input type="checkbox"> Remember me</label> <a href="https://www.youtube.com/shorts/nNCz1lW1kJ0">Forgot password?</a>
        </div>

        <button type='submit'   class="btn"     name='Log In' > Login </button>

        <div class="register-link">
            <p>Don't have an account? <a href='signup.php'>Register</a></p>
        </div>
</form>
</div>
</div>

<?php
# bahagian proses login
#menyemak kewujudan data POST
if(!empty($_POST)){

    #memanggil fail connection.php
    include('connection.php');

    # menhambil data dari form
    $tel_num        =   $_POST['tel_num'];
    $passkey        =   $_POST['passkey'];

    # arahan SQL utk login (cari dlm table pengguna)
    $sql    =   "select * from customer
                 where tel_num      = '$tel_num'
                 and passkey        = '$passkey'    limit 1";
    
    # melakasanakan arahan SQL
    $laksana    =   mysqli_query($condb, $sql);

    # menyemak jika terdapat data pengguna yang login
    if(mysqli_num_rows($laksana)==1){

        # login berjaya + ambil data pengguna
        $m      =   mysqli_fetch_array($laksana);
        $_SESSION['tel_num']    =   $m['tel_num'];
        $_SESSION['rank']       =   $m['rank'];

        # buka fail menu.php
        echo"<script>window.location.href='menu.php';</script>";
}else{
        #login gagal. Papar SQL + error
        die("<script>alert('Login failed. Please check your telephone number and password');
    window.location.href='login.php';</script>");
    }
}
?>
</div>
<?php include('footer.php'); ?>