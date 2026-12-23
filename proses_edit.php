<?php
    include 'koneksi2.php';

    $id_user = (int) $_POST['input_id'];
    $user_baru = $_POST['input_username'];
    $pass_baru = $_POST['input_password'];
    $role_baru = $_POST['input_role'];

    $query_update = "UPDATE user
                     SET username = '$user_baru',
                         password = '$pass_baru',
                         role = '$role_baru'
                     WHERE id_user = $id_user";

    $eksekusi = mysqli_query($koneksi, $query_update);

    if ($eksekusi) {
        header("location: data_user.php");
    } else {
        echo "Data gagal di-update!";
    }
?>                                                              