<?php
include_once "models/user.php";

class UserController {
    private $model;
    private $conn;
    public function __construct($db) {
        $this->model = new User($db);
    }

    public function index() {
        return $this->model->getAll();
    }

    public function add($data) {
        return $this->model->insert(
            $data['nim'], 
            $data['nama'], 
            $data['semester'], 
            $data['jenis_kelamin'], 
            $data['no_hp'], 
            $data['jurusan']
        );
    }

    public function edit($data) {
        return $this->model->update(
            $data['nim'], 
            $data['nama'], 
            $data['semester'], 
            $data['jenis_kelamin'], 
            $data['no_hp'], 
            $data['jurusan']
        );
    }

    public function delete($nim) {
        return $this->model->delete($nim);
    }

    public function get($nim) {
        return $this->model->getByNim($nim);
    }
    public function search($nim) {
        return $this->model->search($nim);
    }



}
?>
