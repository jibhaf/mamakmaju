<link rel="stylesheet" href="signup.css">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>



<?php
# memulakan fungsi session dan memanggil fail header.php
session_start();
include('header.php');
?>
<div class="mainsignup">
<div class="wrapper">
<!-- Bahagian Borang(form) Login -->
<form action = '' method = 'POST'>
    <h1>Signup</h1>
    <div class="input-box">
        <input required type='text'    placeholder='Name'   name='name'><i class='bx  bx-user'  ></i><br>
    </div>
    <div class="input-box">
        <input required type='text'    placeholder='Telephone Number'     name='tel_num'><i class='bx  bx-phone'  ></i><br>
    </div>
    <div class="input-box">
        <input required type='password'   placeholder='Password'   name='passkey'><i class='bx  bx-lock'  ></i> <br>
    </div>
    
    <button type='submit'   class="btn"     name='Sign Up' > Signup </button>

    <div class="register-link">
            <p>Already have an account? <a href='login.php'>Login</a></p>
    </div>

</form>
</div>
</div>
<?php
# bhg proses log in
# menyemak kewujudan data POST
if (!empty($_POST)){

    #memanggil fail connection
    include('connection.php');

    #mengambil data dari borang(form)
    $name       =   $_POST['name'];
    $telnum     =   $_POST['tel_num'];
    $password   =   $_POST['passkey'];

    # data verification : max limit
    if(strlen($telnum) > 13){
        die("<script>
                alert('Invalid telephone number');
                location.href='signup.php';
            </script> ");
    }

    # data verification : min limit
    if(strlen($telnum) < 10){
        die("<script>
                alert('Invalid telephone number');
                location.href='signup.php';
            </script> ");
    }
    
    # semak no tel wujud atau tidak
    $sql_semak      =   "select tel_num from customer where tel_num = '$telnum' ";
    $laksana_semak  = mysqli_query($condb, $sql_semak);
    if(mysqli_num_rows($laksana_semak)==1){
        die("<script>
                alert('Telephone number is already in use. Please use a different phone number');
                location.href='signup.php';
                </script>");
    }
    # proses menyimpan data
    $sql_simpan =   "insert into customer
                    (tel_num, name, passkey, rank)
                    values
                    ('$telnum', '$name', '$password', 'PEMBELI')";
    $laksana    =   mysqli_query($condb,$sql_simpan);

    #pengujian proses menyimpan data
    if($laksana){
        # jika berjaya
        echo " <script>
                    alert('Sign Up succesful');
                    location.href='login.php';
                </script>";
    }else{
        #jika gagal papar punca error
        echo "<p style='color:red; '>Sign Up failed</p>";
        echo $sql_simpan.mysqli_error($condb);
    }
}
?>
<?php include('footer.php'); ?>