<?php
session_start();
include "koneksi.php";

if (isset($_POST['username'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $data = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if (mysqli_num_rows($data) > 0) {
        $d = mysqli_fetch_assoc($data);
        $_SESSION['role']    = $d['role'];
        $_SESSION['user_id'] = $d['id_user'];
        $_SESSION['username']= $d['username'];

        header("location:" . ($d['role'] == 'admin' ? 'admin.php' : 'kasir.php'));
    } else {
        header("location:login.php?error=1");
    }
    exit;
}
?>