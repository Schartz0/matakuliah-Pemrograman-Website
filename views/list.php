<?php
if (isset($_GET['delete'])) {
    $controller->delete($_GET['delete']);
    header("Location: index.php?page=list");
    exit;
}

if (!empty($_GET['search'])) {
    $data = $controller->search($_GET['search']);
} else {
    $data = $controller->index();
}
?>

<link rel="stylesheet" href="assets/style.css">

<h2>Data Mahasiswa</h2>

<!-- Search tanpa form -->
<input type="text" id="searchInput" 
       placeholder="Cari NIM..." 
       value="<?= $_GET['search'] ?? '' ?>" 
       autofocus>
<a href="index.php?page=list">Reset</a>

<br><br>
<a href="index.php?page=add">Tambah Mahasiswa</a>

<table border="1" cellpadding="10">
    <tr>
        <th>NIM</th><th>Nama</th><th>Semester</th><th>Jenis Kelamin</th><th>No HP</th><th>Jurusan</th><th>Aksi</th>
    </tr>
    <?php if ($data->num_rows > 0): ?>
        <?php while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nim'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['semester'] ?></td>
            <td><?= $row['jenis_kelamin'] ?></td>
            <td><?= $row['no_hp'] ?></td>
            <td><?= $row['jurusan'] ?></td>
            <td>
                <a href="index.php?page=edit&nim=<?= $row['nim'] ?>">Edit</a> | 
                <a href="index.php?page=list&delete=<?= $row['nim'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7">Data tidak ditemukan</td></tr>
    <?php endif; ?>
</table>

<script>
const searchInput = document.getElementById('searchInput');

// fokus ke input & kursor di paling belakang
searchInput.focus();
let val = searchInput.value;
searchInput.setSelectionRange(val.length, val.length);

// reload tiap ketik
searchInput.addEventListener('keyup', function() {
    let keyword = this.value;
    window.location.href = "index.php?page=list&search=" + encodeURIComponent(keyword);
});
</script>
