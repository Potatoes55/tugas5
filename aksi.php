<?php include "koneksi.php"; 
 //hapus
 if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM perkuliahan WHERE id='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='perkuliahan.php';</script>";
}
?>
<?php
// edit 
if (isset($_GET['edit'])) {
    $id_edit =$_GET['edit'];
    $query="SELECT * FROM perkuliahan WHERE id='$id_edit'";
    $result=mysqli_query($koneksi,$query);
    $edit_data= mysqli_fetch_assoc($result);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT DATA</title>
</head>
<body>
<h3>edit data</h3>
    <form method="POST" >
        <input type="hidden" name="id" value="<?= $edit_data['id']?>">
         <?php
        $result = mysqli_query($koneksi, "SELECT * FROM dosen");
        ?>
        <select name="id_dosen" required>
            <?php while ($dosen = mysqli_fetch_assoc($result)) { ?>
                <option value="<?= $dosen['id_dosen'] ?>" <?= ($edit_data['id_dosen'] == $dosen['id_dosen']) ? 'selected' : '' ?>>
                    <?= $dosen['nama_dosen'] ?>
                </option>
            <?php } ?>
        </select>

        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM matkul");
        ?>
        <select name="kode_mk" required>
            <?php while ($mk = mysqli_fetch_assoc($result)) { ?>
                <option value="<?= $mk['kode_mk'] ?>" <?= ($edit_data['kode_mk'] == $mk['kode_mk']) ? 'selected' : '' ?>>
                    <?= $mk['nama_mk'] ?>
                </option>
            <?php } ?>
        </select>

        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM mhs");
        ?>
        <select name="nim" required>
            <?php while ($mhs = mysqli_fetch_assoc($result)) { ?>
                <option value="<?= $mhs['nim'] ?>" <?= ($edit_data['nim'] == $mhs['nim']) ? 'selected' : '' ?>>
                    <?= $mhs['nama_mhs'] ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="update">Update</button>
    </form>

    <?php
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $dosen = $_POST['id_dosen'];
    $matkul = $_POST['kode_mk'];
    $nim = $_POST['nim'];

    $update = "UPDATE perkuliahan SET id_dosen='$dosen', kode_mk='$matkul', nim='$nim' WHERE id='$id'";
    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='perkuliahan.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>



   


</body>
</html>