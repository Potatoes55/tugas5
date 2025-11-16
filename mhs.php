<?php

 include "koneksi.php";
 
 session_start(); 
if ( !isset($_SESSION["role"]) || $_SESSION["role"] != "admin"){
    header("location: login.php");
    exit;
}

?>
<h6>hi,<?=$_SESSION['user_id']; ?>!</h6>
<a href="logout.php">logout</a>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h3>tambahkan mahasiswa</h3>
    <form method="POST">
        <input type="text" name="nim" placeholder="masukan nim">
        <input type="text" name="nama_mhs" placeholder="masukan nama mahasiswa">
        <input type="text" name="prodi" placeholder="masukan prodi">

        <button type="submit" name="tambah">tambah</button>
    </form>
        <?php
        if(isset($_POST['tambah'])){
            $nim=mysqli_real_escape_string($koneksi,$_POST['nim']);
            $nama_mhs=mysqli_real_escape_string($koneksi,$_POST['nama_mhs']);
            $prodi=mysqli_real_escape_string($koneksi,$_POST['prodi']);


             if ($nim == '' || $nama_mhs == '' || $prodi == '') {
            echo "<script>alert('data tidak boleh kosong');</script>";

        } else {
           $cek = mysqli_query($koneksi, "SELECT * FROM mhs WHERE nim = '$nim'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('nim sudah ada!');</script>"; 

         }else { $sql="INSERT INTO mhs (nim,nama_mhs,prodi)
                    VALUES ('$nim','$nama_mhs','$prodi')";

            if(mysqli_query($koneksi,$sql)) {

            } else
            echo "error" . $sql . "<br>" . mysqli_error($koneksi);

        }
    }
}
        ?>
        <br>
        <h3>tabel mahasiswa</h3>
         <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>nim</th>
            <th>nama mahasiswa</th>
            <th>prodi</th>
            <th>aksi</th>
        </tr>
        <?php
        $query="SELECT * FROM mhs";
        $result=mysqli_query($koneksi,$query);

        while($ambil=mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?= $ambil['nim']?></td>
                <td><?= $ambil['nama_mhs']?></td>
                <td><?= $ambil['prodi'] ?></td>
               <td>
                <a href="mhs.php?edit_mhs=<?= $ambil['nim'] ?>">Edit</a>      
                <a href="mhs.php?hapus_mhs=<?=$ambil['nim']?>" 
                            onclick="return confirm ('yakin ingin menghapus data in?')">hapus</a>
                    </td>
            </tr>

            <?php
        }
        ?>
    </table>
    <br>
    <a href='perkuliahan.php'><button type="button">balik</button></a>
</body>
</html>

<!-- edit mhs -->
 <?php 
    if (isset($_GET['hapus_mhs'])) {
    $id = $_GET['hapus_mhs'];
    mysqli_query($koneksi, "DELETE FROM mhs WHERE nim='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='mhs.php';</script>";
}

//edit
if (isset($_GET['edit_mhs'])) {
    $edit_mhs=mysqli_real_escape_string($koneksi,$_GET['edit_mhs']);
    $query = "SELECT * FROM mhs WHERE nim='$edit_mhs'";
    $result = mysqli_query($koneksi,$query);
    $ambil=mysqli_fetch_array($result);
}
if ($ambil){


    ?>
    <h3>Edit Mahasiswa (NIM: <?= ($ambil['nama_mhs']) ?>)</h3>
<form method="POST">
    <input type="hidden" name="old" value="<?= $ambil['nim']?>">
    <input type="text" name="nim" value="<?= $ambil['nim']?>">
    <input type="text" name="nama_mhs" value="<?= $ambil['nama_mhs']?>">
    <input type="text" name="prodi" value="<?= $ambil['prodi']?>">
    <button type="submit" name="update">update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $old =mysqli_real_escape_string($koneksi, $_POST['old']);
    $nama_mhs = $_POST['nama_mhs'];
    $prodi = $_POST['prodi'];
    $nim = $_POST['nim'];

    $update = "UPDATE mhs SET nim='$nim', nama_mhs='$nama_mhs', prodi='$prodi' WHERE nim='$old'";
    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='mhs.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
}
?>
   
 