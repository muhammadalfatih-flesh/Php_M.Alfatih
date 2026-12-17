<?php
    include 'koneksi2.php';


    $id_yang_dihapus = $_GET['id'];

    
    $query_hapus = "DELETE FROM user WHERE id_user = $id_yang_d>

    // Eksekusi
    mysqli_query($koneksi, $query_hapus);

    // Kembalikan ke halaman tabel
    header("location: data_user.php");
?>