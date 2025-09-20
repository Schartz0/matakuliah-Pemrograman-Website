<?php

if ($_POST) {
    $controller->add($_POST);
    header("Location: index.php?page=list");
    exit;
}
?>

<link rel="stylesheet" href="assets/style.css">

<div class="form-container">
    <h2>Tambah Mahasiswa</h2>
    <form method="post" action="index.php?page=add">
        NIM: <input type="text" name="nim" required><br>
        Nama: <input type="text" name="nama" required><br>
        Semester: <input type="number" name="semester" required><br>
        Jenis Kelamin: 
        <select name="jenis_kelamin">
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br>
        No HP: <input type="text" name="no_hp"><br>
        Jurusan: <input type="text" name="jurusan" required><br>
        <button type="submit">Simpan</button>
    </form>
</div>

