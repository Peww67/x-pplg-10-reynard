<?php include 'kalkulasi.php'; ?>
<html>
    <head>
        <title>Konversi Mata  Uang</title>
    </head>
    <body>
        <h1>Rp <?= $rp; ?></h1>
        <h1>$ <?= $dollar; ?></h1>
        <h1>฿ <?= $baht; ?></h1>
        <h1>¥<?= $yen; ?></h1>
        <hr>
        <form action="" method = "get">
            <label>Rupiah</label>
            <input type="number" name="rupiah" id="">
            <input type="submit" name="dor" value = "rp">
            <br>
            <label>dollar</label>
            <input type="number" name="dollar" id="">
            <input type="submit" name="dor" value = "dl">
            <br>
            <label>baht</label>
            <input type="number" name="baht" id="">
            <input type="submit" name="dor" value = "bht">
            <br>
            <label>Yen</label>
            <input type="number" name="Yen" id="">
            <input type="submit" name="dor" value = "y">
            <br>
        </form>
        <a href="index.php">
            <button>Bersihkan</button>
        </a>
    </body>
</html>