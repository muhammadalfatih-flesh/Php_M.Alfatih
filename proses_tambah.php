<?php

    include 'koneksi2.php';

    
    $user = $_POST['input_username'];
    $pass = $_POST['input_password'];
    $role = $_POST['input_role'];


    $query = "INSERT INTO user (username, password, role) VALUE>


    $eksekusi = mysqli_query($koneksi, $query);


    if ($eksekusi) {
        header("location: data_user.php");
    } else {
        echo "Gagal menyimpan data ke lemari besi MySQL!";
    }
?>