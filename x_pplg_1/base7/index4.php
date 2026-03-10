<?php
function cek_data($data){
    
    if(isset($_GET[$data]) == true){
        return $_GET[$data];
    }else{
        return "0";
    }
}

function hasil ($a, $b){
    if cek_data("dor")
}
cek_data('angka1');
cek_data('angka2');
?>
<html>
    <head>
        <title></title>
    </head>
    <body>
        <form action="" method="get">
            <label >angka pertama</label>
            <input type="number" name="angka1">
            <label >angka kedua</label>
            <input type="number" name="angka2">
            <input type="submit" value="Tambah">
            
        </form>
    </body>
</html>