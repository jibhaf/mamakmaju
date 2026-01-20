<?php
date_default_timezone_set("Asia/Kuala_Lumpur");

#hubungan dengan pangkalan data
$condb = mysqli_connect('localhost','root','');

#pangkalan data
mysqli_select_db($condb,'tempah_makanan');

?>