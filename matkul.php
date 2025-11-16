<?php include "koneksi.php";

session_start(); 
if ( !isset($_SESSION["role"]) || $_SESSION["role"] != "admin"){
    header("location: login.php");
    exit;
}

?>
<h6>hi,<?=$_SESSION['role']; ?>!</h6>
<a href="logout.php">logout</a>
<h3>masukan mata kuliah</h3>
<form method="POST">
    <input type="text" name="kode_mk" placeholder=" masukan kode matkul">
    <input type="text" name="nama_mk" placeholder="masukan nama matkul">
    <input type="date" name="tanggal">
    <input type="time" name="jam">
    <input type="sks" name="sks" placeholder="masukan sks">
    
    <button type="submit" name="tambah">tambah</button>
</form>

<?php
if(isset($_POST['tambah'])) {
    $kode_mk=mysqli_real_escape_string($koneksi,$_POST['kode_mk']);
    $nama_mk=mysqli_real_escape_string($koneksi,$_POST['nama_mk']);
    $tanggal=mysqli_real_escape_string($koneksi,$_POST['tanggal']);
    $jam=mysqli_real_escape_string($koneksi,$_POST['jam']);
    $sks=mysqli_real_escape_string($koneksi,$_POST['sks']);



if ($kode_mk == '' || $nama_mk == '') {
            echo "<script>alert('data tidak boleh kosong');</script>";

        } else {
           $cek = mysqli_query($koneksi, "SELECT * FROM matkul WHERE kode_mk = '$kode_mk'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('matkul sudah ada!');</script>"; 

         }else { $sql="INSERT INTO matkul (kode_mk,nama_mk,tanggal,jam,sks) 
            VALUES ('$kode_mk','$nama_mk','$tanggal','$jam','$sks')";

        if(mysqli_query($koneksi,$sql)) {

        } else 
        echo "error" . $sql . "<br>" . mysqli_error($koneksi);
}
        }
    }
?>
   
<br>
<table border="1" cellpadding="5" cellspacing="0"> 
    <tr>
        <th>kode matkul</th>
        <th>nama_matkul</th>
        <th>tanggal</th>
        <th>jam</th>
        <th>sks</th>
        <th>aksi</th>
    </tr>

   
<?php

    $matkul="SELECT * FROM matkul";
    $result=mysqli_query($koneksi,$matkul);
    
while($hasil=mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?="{$hasil['kode_mk']}"?></td>
        <td><?="{$hasil['nama_mk']}"?></td>
        <td><?= "{$hasil['tanggal']}"?> </td>
        <td><?= "{$hasil['jam']}"?> </td>
        <td><?= "{$hasil['sks']}" ?></td>
        <td>
                <a href="matkul.php?edit=<?= $hasil['kode_mk'] ?>">Edit</a>      
                <a href="matkul.php?hapus=<?=$hasil['kode_mk']?>" 
                           onclick="return confirm ('hapus data ini?')" >hapus</a>
                    </td>
    </tr>

    <?php
}
?>
</table>
<!-- edit mhs -->
 <?php 
    if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM matkul WHERE kode_mk='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='dosen.php';</script>";
}

//edit
$ambil = null;
if (isset($_GET['edit'])) {
    $edit_dosen=mysqli_real_escape_string($koneksi,$_GET['edit']);
    $query = "SELECT * FROM matkul WHERE kode_mk='$edit_dosen'";
    $result = mysqli_query($koneksi,$query);
   $hasil=mysqli_fetch_array($result);
}
if ($hasil){


    ?>
    <h3>Edit Matkul  <?= ($hasil['nama_mk']) ?></h3>
<form method="POST">
    <input type="hidden" name="old" value="<?= $hasil['kode_mk']?>">
    <input type="text" name="kode_mk" value="<?= $hasil['kode_mk']?>">
    <input type="text" name="nama_mk" value="<?= $hasil['nama_mk']?>">
    <input type="text" name="tanggal" value="<?= $hasil['tanggal']?>">
    <input type="text" name="jam" value="<?= $hasil['jam']?>">
    <input type="text" name="sks" value="<?= $hasil['sks']?>">
  
    <button type="submit" name="update">update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $old =mysqli_real_escape_string($koneksi, $_POST['old']);
    $nama_mk = $_POST['nama_mk'];
    $kode_mk = $_POST['kode_mk'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $sks = $_POST['sks'];
   

    $update = "UPDATE matkul SET kode_mk='$kode_mk', nama_mk='$nama_mk'
    , tanggal='$tanggal', jam='$jam', sks='$sks'
     WHERE kode_mk='$old'";
    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='matkul.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
}
?>
<br>
<a href='perkuliahan.php'><button type="button">balik</button></a>