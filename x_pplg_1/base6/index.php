<?php include 'db.php'; ?>
<html>
    <head>
        <title>Ambil data dari db</title>
    </head>
    <body>
        <h1>Daftar Guru Terfavorit</h1>
        <a href="tambah.php">Tambah Guru</a>
        <table border="1">
            
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th>Hari</th>
            </tr>
            <?php
            // query = permintaan, kita minta data ke db
            $data = mysqli_query($db, "SELECT * FROM jadwal");

            // ambil hasil query baris demi baris
            while ($item = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?php echo $item["no"]; ?></td>
                    <td><?php echo $item["nama_guru"]; ?></td>
                    <td><?php echo $item["mata_pelajaran"]; ?></td>
                    <td><?php echo $item["hari"]; ?></td>
                </tr>
                <?php
            }
            ?>
        </table>

        <hr>
        <h1>Daftar temen ksayangan</h1>
        <a href="tambah_teman.php">Tambah teman</a>
        <!-- buat sama seperti diatas tapiii-->
        <!-- yang diambil cuman nama-->
         
    </body>
</html>