
<?php
include 'koneksi2.php';

$query = "SELECT * FROM user";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pengguna Sistem</title>

    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #1a237e;
            color: white;
        }
    </style>
</head>

<body>

    <h2>Daftar Pengguna Sistem RPL</h2>

    <a href="tambah_user.php">Tambah User Baru</a>

    <br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php
        if ($hasil && mysqli_num_rows($hasil) > 0) {
            while ($baris = mysqli_fetch_assoc($hasil)) {
        ?>

        <tr>
            <td><?php echo $baris['id_user']; ?></td>

<td><?php echo $baris['username']; ?></td>
            <td><?php echo $baris['role']; ?></td>
            <td>
                <a href="hapus.php?id=<?php echo $baris['id_use>
                   onclick="return confirm('Yakin ingin menghap>
                    Hapus
                </a>
            </td>
        </tr>

        <?php
            }
        } else {
        ?>

        <tr>
            <td colspan="4">Belum ada data pengguna.</td>
        </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>