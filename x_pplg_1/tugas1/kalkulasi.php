<?php
// $a = 9;
// ternary operator
// echo ($a == 10) ? "Angka Sepuluh" : "Bukan Angka Sepuluh!";
// if($a == 10){
//     echo "Angka sepuluh!";
// }else{
//     echo "Bukan Angka Sepuluh!";
// }

$rp = $dollar = $baht = $yen = 0;

function cek_data($data){
    return (isset($_GET[$data]) == TRUE) ? ($_GET[$data] == NULL) ? 0 : $_GET[$data] : 0;
}

// fungsi
function konversi_rp($rupiah){
    global $rp,$dollar,$baht,$yen;
    $rp = $rupiah;
    $dollar = $rupiah * 0.000059;
    $baht = $rupiah * 0.0018;
    $yen = $rupiah * 0.0093;
    } 
// logika
if(cek_data("dor") == "rp"){
    konversi_rp(cek_data("rupiah"));
}