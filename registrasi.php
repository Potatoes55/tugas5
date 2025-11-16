<?php include 'koneksi.php';

if(isset($_POST['register'])) {
    
    $username= mysqli_real_escape_string($koneksi,$_POST['username']);
    $pass= mysqli_real_escape_string($koneksi,$_POST['password']);
    $pass2 =mysqli_real_escape_string($koneksi,$_POST['password2']);
   

    if ($pass !== $pass2 ) {
        echo "<script>alert('password tidak sesuai!')</script>";
        exit;
    } else {
        $cek = mysqli_query($koneksi, "
        SELECT * FROM users
        WHERE email = '$username'
        ");
        
        if (mysqli_num_rows($cek) > 0) {
            echo "Data sudah ada, tidak bisa disimpan dua kali!";

        } else { 
           
            $hash = password_hash($pass, PASSWORD_DEFAULT); 
            
            $sql="INSERT INTO users (email,pass)
                VALUES ('$username','$hash')";
            
        if(mysqli_query($koneksi,$sql)) {
                echo "<script>alert('registrasi berhasil, silakan login!'); window.location='login.php';</script>";
        } else 
        echo "error" . $sql . "<br>" . mysqli_error($koneksi); 
    }
}
}



?>


<title>halaman registrasi</title>
<h1>halaman registrasi</h1>
<style> label { 
        display: block;
}
    </style>
<form method="POST">
    <ul>
        <li>
            <label for="username">username : </label>
            <input type="text" name="username" id="username" autocomplete="off">
        </li>
        <li>
            <label for="password">password</label>
            <input type="password" name="password" id="password" >
        </li>
        <li>
            <label for="password2">konfirmasi password</label>
            <input type="password" name="password2" id="password2">
        </li>
        <li>
            <button type="submit" name="register">register!</button>
        </li>
    </ul>
</form>