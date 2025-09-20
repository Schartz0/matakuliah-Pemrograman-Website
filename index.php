<?php
include "config.php";
include "controllers/UserController.php";

$controller = new UserController($conn);

$page = $_GET['page'] ?? 'list';

switch ($page) {
    case 'list':
        include "views/list.php";
        break;

    case 'add':
        include "views/add.php";
        break;

    case 'edit':
        include "views/edit.php";
        break;

    default:
        echo "<h2>Halaman tidak ditemukan!</h2>";
        break;
}
