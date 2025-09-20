<?php
// ambil nim dari URL
$nim = $_GET['nim'] ?? null;

// ambil data mahasiswa via controller
$row = $nim ? $controller->get($nim) : null;

// kalau form disubmit, update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->edit($_POST);
    header("Location: index.php?page=list");
    exit;
}
?>

<<link rel="stylesheet" href="assets/style.css">

<div class="form-container">
    <h2><?= isset($row) ? "Edit Mahasiswa" : "Tambah Mahasiswa" ?></h2>

    <form method="post" action="">
        NIM: 
        <input type="text" name="nim" 
               value="<?= $row['nim'] ?? '' ?>" 
               <?= isset($row) ? 'readonly' : 'required' ?>>
        <br>

        Nama: 
        <input type="text" name="nama" 
               value="<?= $row['nama'] ?? '' ?>" required>
        <br>

        Semester: 
        <input type="number" name="semester" 
               value="<?= $row['semester'] ?? '' ?>" required>
        <br>

        Jenis Kelamin: 
        <select name="jenis_kelamin">
            <option value="Laki-laki" <?= (isset($row) && $row['jenis_kelamin']=='Laki-laki')?'selected':'' ?>>Laki-laki</option>
            <option value="Perempuan" <?= (isset($row) && $row['jenis_kelamin']=='Perempuan')?'selected':'' ?>>Perempuan</option>
        </select>
        <br>

        No HP: 
        <input type="text" name="no_hp" 
               value="<?= $row['no_hp'] ?? '' ?>">
        <br>

        Jurusan: 
        <input type="text" name="jurusan" 
               value="<?= $row['jurusan'] ?? '' ?>" required>
        <br>

        <button type="submit"><?= isset($row) ? "Update" : "Simpan" ?></button>
    </form>
</div>

