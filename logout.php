<?php
# fungsi session
session_start();

# hapus nilai pembolehubah session
session_unset();

# hentikan fungsi session
session_destroy();

echo"<script>window.location.href='index.php';</script>";
?>