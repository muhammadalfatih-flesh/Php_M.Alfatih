<?php
include 'koneksi2.php';

$hasil = mysqli_query($koneksi, "SELECT * FROM user");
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
            padding: 10px;                                                  text-align: center;
        }                                                       
        th {
            background-color: #1a237e;
            color: white;
        }

        .aksi a {
            display: block;
            margin: 5px 0;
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

            <td class="aksi">
                <a href="edit_user.php?id=<?php echo $baris['id_user']; ?>">
                    Edit
                </a>

                <a href="hapus.php?id=<?php echo $baris['id_user']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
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

        <?php                                                           }
        ?>

    </table>

</body>
</html>

