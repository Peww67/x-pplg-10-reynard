<!-- how to use looping for, for list -->
<?php
// syntax = tata cara coding yang benar
// for (start from, rules, step)

// cara operator assignment
// variabel = variabel + berapa
// variabel+=berapa
// variabel++ (khusu untuk 1 saja)

// warna
$cerah = ["merah", "kuning", "biru"];
$cerah = ["hitam", "coklat", "ungu"];

$jadwal = [
    "No" => 1,
    "nama" => "Mr Geza",
    "pelajaran" => "BK",
    "hari" => "kamis"
];

echo $jadwal['pelajaran'], "<br>"

for ($a = 1; $a < 6; $a+=1){
    echo $a;
    echo "<br>";
}
?>