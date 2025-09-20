<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM mahasiswa";
        return $this->conn->query($sql);
    }

    public function getByNim($nim) {
        $sql = "SELECT * FROM mahasiswa WHERE nim='$nim'";
        return $this->conn->query($sql)->fetch_assoc();
    }

    public function insert($nim, $nama, $semester, $jenis_kelamin, $no_hp, $jurusan) {
        $sql = "INSERT INTO mahasiswa (nim, nama, semester, jenis_kelamin, no_hp, jurusan) 
                VALUES ('$nim', '$nama', '$semester', '$jenis_kelamin', '$no_hp', '$jurusan')";
        return $this->conn->query($sql);
    }

    public function update($nim, $nama, $semester, $jenis_kelamin, $no_hp, $jurusan) {
        $sql = "UPDATE mahasiswa 
                SET nama='$nama', semester='$semester', jenis_kelamin='$jenis_kelamin', 
                    no_hp='$no_hp', jurusan='$jurusan' 
                WHERE nim='$nim'";
        return $this->conn->query($sql);
    }

    public function delete($nim) {
        $sql = "DELETE FROM mahasiswa WHERE nim='$nim'";
        return $this->conn->query($sql);
    }
    public function search($nim) {
    $nim = $this->conn->real_escape_string($nim);
    return $this->conn->query("SELECT * FROM mahasiswa WHERE nim LIKE '%$nim%'");
}

}
?>
