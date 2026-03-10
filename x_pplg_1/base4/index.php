<?php
$db = include 'connect.php';

mysqli_query(
    $db,
    "SELECT * FROM jadwal"
); 

// tipe data list
$jadwal = ["Sejarah", "Cloud Computing", "Diskrit 1", "Digital Marketing", "Kriminologi"];
echo $jadwal[0];

// list multi dimensional
$buah = [
    ["kiwi", "melon", "anggur ijo"]
    ["pear", "apel", "kelengkeng"]

];

echo $buah[0][0];
echo "<br>";
echo $buah[0][1];
echo "<br>";
echo $buah[0][2];
echo "<br>";

for ($a = 0; $a <= 2; $a++){
    echo $a;
    echo "<br>";
}

?>  




<html>
    <head>
        <title>
            Mengambil data dari database
        </title>
    </head>
    <body>
        
    </body>
</html>