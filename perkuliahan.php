<?php include 'koneksi.php';
session_start(); 
if ( !isset($_SESSION["role"]) || $_SESSION["role"] != "admin"){
    header("location: login.php");
    exit;
}

?>
<h6>hi,<?=$_SESSION['role']; ?>!</h6>
<a  href ="logout.php" align="right">logout</a>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<!-- tambah mhs -->
<br>
<h4>tambah mahasiswa</h4>
<form method="POST">

         <?php $query="SELECT * FROM dosen";
            $result=mysqli_query($koneksi,$query);
        ?>

        <select name="id_dosen">
            <option value="">--pilih dosen--</option>
            <?php while($dosen=mysqli_fetch_assoc($result)){
                ?>

                <option value=<?="{$dosen['id_dosen']}"?>><?="{$dosen['nama_dosen']}"?></option>

                <?php
            }
            ?>
           
        </select>
<?php $query="SELECT * FROM matkul";
            $result=mysqli_query($koneksi,$query);
        ?>
        
        <select name="kode_mk">

            <option value="">pilih matkul</option>

            <?php while($hasil=mysqli_fetch_assoc($result)){
                ?>

                <option value=<?="{$hasil['kode_mk']}"?>><?="{$hasil['nama_mk']}"?></option>

                <?php
            }
            ?>
           
        </select>

        <?php $query="SELECT * FROM mhs";
                $result=mysqli_query($koneksi,$query);
           ?>
             <select name="nim">   

             <option value="">pilih mhs</option>

               <?php
                while($hasil=mysqli_fetch_assoc($result)) {
                    ?>
                    <option value=<?="{$hasil['nim']}"?>><?="{$hasil['nama_mhs']}"?></option>
                    <?php
                }
?>
</select>
<button type="submit" name="tambah">tambah</button>
    </form>
    <?php
    if(isset($_POST['tambah'])) {
        $kode_mk = mysqli_real_escape_string($koneksi,$_POST['kode_mk']);
        $mhs = mysqli_real_escape_string($koneksi,$_POST['nim']);
        $dosen= mysqli_real_escape_string($koneksi,$_POST['id_dosen']);


    
    if ($kode_mk == '' || $mhs == '' || $dosen == '') {
            echo "<script>alert('data tidak boleh kosong');</script>";

        } else {
           $cek = mysqli_query($koneksi, "
        SELECT * FROM perkuliahan 
        WHERE nim = '$mhs' AND kode_mk = '$kode_mk'
        ");
        
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('matkul sudah ada!');</script>"; 

         } else {$sql="INSERT INTO perkuliahan (id_dosen,kode_mk,nim)
                VALUES ('$dosen','$kode_mk','$mhs')";

        if(mysqli_query($koneksi,$sql)) {

        } else 
        echo "error" . $sql . "<br>" . mysqli_error($koneksi);
}
        }
    }
?>
   

<br>


<!-- CARI -->
<h4>cari dosen</h4>
<form method="POST" >
    <input type="text" name="keyword" placeholder="masukan keyword pencarian.." autocomplete="off">
    <button type="submit" name="cari">cari</button>
</form>

    
<?php

// pagination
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

$query = "SELECT * FROM mhs,dosen,matkul,perkuliahan WHERE mhs.nim = perkuliahan.nim AND dosen.id_dosen = perkuliahan.id_dosen AND matkul.kode_mk = perkuliahan.kode_mk LIMIT $halaman_awal, $batas";
$result = mysqli_query($koneksi,$query);


if (isset($_POST['cari'])) {
    $cari = mysqli_real_escape_string($koneksi, $_POST['keyword']); 

    if ($cari != '') {
        $query = "
            SELECT * FROM mhs
            JOIN perkuliahan ON mhs.nim = perkuliahan.nim
            JOIN dosen ON dosen.id_dosen = perkuliahan.id_dosen
            JOIN matkul ON matkul.kode_mk = perkuliahan.kode_mk
            WHERE dosen.nama_dosen LIKE '%$cari%'
                OR mhs.nim LIKE '%$cari%' 
               OR mhs.nama_mhs LIKE '%$cari%'
               OR matkul.nama_mk LIKE '%$cari%'
        ";
        $result = mysqli_query($koneksi, $query);
    }
}


?>



<!-- tabel tampil -->
<br>

<h3>TABEL PERKULIAHAN</h3>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>no</th>
            <th>nim</th>
            <th>nama mahasiswa</th>
            <th>prodi</th>
            <th>nama matkul</th>
            <th>dosen</th>
            <th>aksi</th>
        </tr>
        <?php  
            $no =1;
            while($ambil=mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?=$no++?></td>
                    <td><?=$ambil['nim']?></td>
                    <td><?=$ambil['nama_mhs']?></td>
                    <td><?=$ambil['prodi']?></td>
                    <td><?=$ambil['nama_mk']?></td>
                    <td><?=$ambil['nama_dosen']?></td>
                    <td>
                <a href="aksi.php?edit=<?= $ambil['id'] ?>">Edit</a>      
                <a href="aksi.php?hapus=<?=$ambil['id']?>" 
                            onclick="return confirm ('yakin ingin menghapus data in?')">hapus</a>
                    </td>
                </tr>

                <?php
            }
        ?>
    </table>

<div style="margin-top: 10px;">
    <?php for ($i =1; $i <= $total_halaman; $i++) {
        if ($i == $halaman) {
            ?>
            <strong><?php $i ?></strong>

            <?php 
        } else {
            ?>
            <a href="?halaman= <?= $i ?>"><?= $i ?> </a>
       <?php
        }
    }
    ?>
 </div>

 <br>
 <a href='perkuliahan.php'><button type="button">kembali</button></a>
<br> <br>
 <a href='mhs.php'><button type="button">tambah mahasiswa</button></a>
 <a href='dosen.php'><button type="button">tambah dosen</button></a>
 <a href='matkul.php'><button type="button">tambah matkul</button></a>
 

</body>
</html>




