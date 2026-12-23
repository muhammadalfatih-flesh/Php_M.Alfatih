<?php
    include 'koneksi2.php';                                     
    $id_edit = $_GET['id'];                                     
    $query = "SELECT * FROM user WHERE id_user = $id_edit";
    $hasil = mysqli_query($koneksi, $query);

    $data_lama = mysqli_fetch_assoc($hasil);                    ?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data User</title>
</head>
<body style="font-family: Arial; margin: 40px;">
    <h2>Form Edit Pengguna</h2>

    <form action="proses_edit.php" method="POST">

        <input type="hidden" name="input_id" value="<?php echo >

        <label>Username :</label><br>
        <input type="text" name="input_username" value="<?php e>
        <label>Password (Ketik ulang jika ingin diubah) :</labe>        <input type="password" name="input_password" required> >

        <label>Role :</label><br>
        <select name="input_role">
            <option value="<?php echo $data_lama['role']; ?>"><>
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select> <br><br>

        <button type="submit">Update Data</button>
        <a href="data_user.php">Batal</a>
    </form>
</body>
</html>