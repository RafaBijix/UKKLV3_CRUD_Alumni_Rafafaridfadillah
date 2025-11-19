<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href=style.css>
</head>
<body>
    <video autoplay loop muted id="background-video">
    <source src="sv.mp4" type="video/mp4">
    Your browser does not support the video tag.
    </video>
    <h2>Data Alumni Sekolah</h2>
    <a href="tambah.php" id="tambahdata">+ Tambah Data</a>

    <!-- form pencarian -->
    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="cari" placeholder="Cari berdasarkan nama..."
        value="<?= isset($_GET['cari'])? $_GET['cari'] : '' ?>">
        <button type="submit">Cari</button>
    </form>

    <?php if (isset($_GET['cari']) && $_GET['cari'] != '') : ?>
        <a href ="index.php" style="
        display: inline-block;
        margin-bottom: 20px;
        margin-top: 10px;
        padding: 8px 12px;
        background: #c82333;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;">Balik🥀
        </a>
    <?php endif; ?>
    <div class="table-wrapper">
        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Tahun Lulus</th>
                <th>Jurusan</th>
                <th>Pekerjaan Saat Ini</th>
                <th>Nomor Telepon</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Perubahan</th>
            </tr>

            <?php
            // Logika pencarian
           
            if (isset($_GET['cari'])) {
                $cari = $_GET['cari'];
                $result = mysqli_query($conn, "SELECT * FROM alumni
                WHERE Nama_Lengkap LIKE '%$cari%' 
                OR Jurusan LIKE '%$cari%'
                OR Pekerjaan_Saat_Ini LIKE '%$cari%'
                OR Tahun_Lulus LIKE '%$cari%' ");
        } else {
                $result = mysqli_query($conn, "SELECT * FROM alumni");
            }

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>{$row['Id_Alumni']}</td>
                    <td>{$row['Nama_Lengkap']}</td>
                    <td>{$row['Tahun_Lulus']}</td>
                    <td>{$row['Jurusan']}</td>
                    <td>{$row['Pekerjaan_Saat_Ini']}</td>
                    <td>{$row['Nomor_Telepon']}</td>
                    <td>{$row['Email']}</td>
                    <td>{$row['Alamat']}</td>
                    <td>
                        <a href='edit.php?id={$row['Id_Alumni']}' >Edit</a>
                        <a href='hapus.php?id={$row['Id_Alumni']}' 
                        onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">Hapus</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>