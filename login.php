<?php  
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pass  = mysqli_real_escape_string($koneksi, $_POST['password']);

   
    $sql = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($sql);

  
    if ($user && password_verify($pass, $user['pass'])) {

      
        $_SESSION['email'] = $user['email'];

      
        $cek_mhs = mysqli_query($koneksi, 
            "SELECT * FROM mhs WHERE email_mhs='$email'");
        
        if (mysqli_num_rows($cek_mhs) > 0) {
            $_SESSION['role'] = "mhs";
            header("Location: mahasiswa.php");
            exit;
        }

      
        $cek_dosen = mysqli_query($koneksi, 
            "SELECT * FROM dosen WHERE email_dosen='$email'");
        
        if (mysqli_num_rows($cek_dosen) > 0) {
            $_SESSION['role'] = "dosen";
            header("Location: dosen2.php");
            exit;
        }

     
        $cek_admin = mysqli_query($koneksi, 
            "SELECT * FROM admin WHERE email_admin='$email'");
        
        if (mysqli_num_rows($cek_admin) > 0) {
            $_SESSION['role'] = "admin";
            header("Location: perkuliahan.php");
            exit;
        }

       
        echo "<script>alert('Email tidak terdaftar pada sistem manapun!');</script>";
        
    } else {
        echo "<script>alert('Email atau password salah!');</script>";
    }
}
?>



<h3>silahkan login</h3>

<h3>Silakan Login</h3>
<form method="POST">
    <label>Email:</label>
    <input type="text" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit" name="login">Login</button>
</form>

<p>belum punya akun?</p>
<a href="registrasi.php">register</a>