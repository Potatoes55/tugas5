<?php include "koneksi.php"; 
session_start(); 
if ( $_SESSION['role'] != 'dosen') {
    header("location: login.php");
    exit;
}
$dosen= $_SESSION['email'];


?>
<h6>hi,<?=$_SESSION['email']; ?>!</h6>
<a href="logout.php">logout</a>
<br>
<a href="dosen2.php?page=main"><button type="button">main</button></a>
<a href="dosen2.php?page=jadwal"><button type="button">jadwal kuliah</button></a>
<a href="dosen2.php?page=cekmatkul"><button type="button">cek matkul</button></a>


<?php
$batas =isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$sql_count = "SELECT COUNT(*) AS total 
              FROM mhs,dosen,matkul,perkuliahan 
              WHERE mhs.nim = perkuliahan.nim 
              AND dosen.id_dosen = perkuliahan.id_dosen 
              AND matkul.kode_mk = perkuliahan.kode_mk";


$result_hitung = mysqli_query($koneksi,$sql_count);
$total_data = mysqli_fetch_assoc($result_hitung)['total'];
$total_halaman = ceil($total_data / $batas);


$page= isset($_GET['page']) ? $_GET['page'] : "main";

if ($page == "main") {
   
echo"<h2>silahkan pilih menu</h2>";


}

if ($page == "jadwal") : ?>

<?php 

$query="SELECT * FROM mhs
    JOIN perkuliahan ON mhs.nim = perkuliahan.nim
    JOIN dosen ON dosen.id_dosen = perkuliahan.id_dosen
    JOIN matkul ON matkul.kode_mk = perkuliahan.kode_mk
    WHERE dosen.email_dosen = '$dosen'";
$result=mysqli_query($koneksi,$query);
?>

<h3>jadwal kuliah</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>no</th>
        <th>Nama Matkul</th>
        <th>tanggal</th>
        <th>jam</th>
        <th>sks</th>
    </tr>
<?php 
$no=1;
while($ambil=mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?=$no++?></td>
            <td><?="{$ambil['nama_mk']}"?></td>
            <td><?="{$ambil['tanggal']}"?></td>
            <td><?="{$ambil['jam']}"?></td>
            <td><?="{$ambil['sks']}"?></td>
        </tr>


    <?php endwhile; ?>
    </table>
<div style="margin-top: 10px;">
<?php for ($i = 1; $i <= $total_halaman; $i++) : ?>

    <?php if ($i == $halaman) : ?>
        <strong><?= $i ?></strong>
    <?php else : ?>
        <a href="dosen2.php?page=jadwal&halaman=<?= $i ?>"><?= $i ?></a>
    <?php endif; ?>

<?php endfor; ?>
</div>
<?php endif; ?>



<?php 
if ($page == "cekmatkul") {
?>

<h3>Cek Matkul</h3>

<form method="POST">
    <input type="text" name="keyword" placeholder="Masukkan keyword..." autocomplete="off">
    <button type="submit" name="cari">Cari</button>
</form>

<br>



<?php


if (isset($_POST['cari'])) {

    $cari = mysqli_real_escape_string($koneksi, $_POST['keyword']);

    $query = "
        SELECT mhs.nama_mhs, mhs.nim, matkul.nama_mk
        FROM perkuliahan
        JOIN mhs ON mhs.nim = perkuliahan.nim
        JOIN matkul ON matkul.kode_mk = perkuliahan.kode_mk
        JOIN dosen ON dosen.id_dosen = perkuliahan.id_dosen
        WHERE dosen.email_dosen = '$dosen'
          AND (matkul.nama_mk LIKE '%$cari%' 
            OR matkul.tanggal LIKE '%$cari%'
            OR matkul.jam LIKE '%$cari%'
            OR matkul.sks = '%$cari%')
    ";

} else {
    
    $query = "
        SELECT mhs.nama_mhs, mhs.nim, matkul.nama_mk
        FROM perkuliahan
        JOIN mhs ON mhs.nim = perkuliahan.nim
        JOIN matkul ON matkul.kode_mk = perkuliahan.kode_mk
        JOIN dosen ON dosen.id_dosen = perkuliahan.id_dosen
        WHERE dosen.email_dosen = '$dosen'
    ";
}?>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Nama Mahasiswa</th>
        <th>NIM</th>
        <th>Matkul</th>
    </tr>
    <?php

$result = mysqli_query($koneksi, $query);


while ($ambil = mysqli_fetch_assoc($result)) :
?>
    <tr>
        <td><?= $ambil['nama_mhs'] ?></td>
        <td><?= $ambil['nim'] ?></td>
        <td><?= $ambil['nama_mk'] ?></td>
    </tr>

 
<?php endwhile; ?>



<?php }
?>
   </table>






