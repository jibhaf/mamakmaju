<link rel="stylesheet" href="butang-saiz.css">

<!-- fungsi ubah saiz butang bagi kemudahan pengguna -->
<script>

function ubahsaiz(gandaan) {
    //mendapatkan saiz semasa tulisan pada jadual
    var saiz = document.getElementById("saiz");
    var saiz_semasa = saiz.style.fontSize || 1;

    if(gandaan==2) {
        saiz.style.fontSize = "1em";
    } else {
        saiz.style.fontSize = ( parseFloat(saiz_semasa) + (gandaan * 0.2)) + "em";
    }
}
</script>

<!-- Kod untuk mengubah saiz tulisan(font size) -->
<!---| Change font size |
    <input name='rb' type='button' value='reset'            onclick="ubahsaiz(2)" />
    <input name='r'  type='button' value='&nbsp; + &nbsp;'  onclick="ubahsaiz(1)" />
    <input name='rk' type='button' value='&nbsp; - &nbsp;'  onclick="ubahsaiz(-1)" />-->

[ Print ]
 <button class='btn' onclick="window.print()">Print</button>