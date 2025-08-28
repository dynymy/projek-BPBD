<?php
session_start();
require_once '../config/database.php';
require_once '../controllers/AuthController.php';
require_once '../controllers/DokumenController.php';

// Routing sederhana
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$method = $_SERVER['REQUEST_METHOD'];

$authController = new AuthController();
$dokumenController = new DokumenController();

switch ($url) {
    case '':
    case 'login':
        if ($method == 'GET') $authController->showLogin();
        if ($method == 'POST') $authController->login();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'dashboard':
        $dokumenController->index();
        break;
    case 'dokumen/add':
        if ($method == 'GET') $dokumenController->add();
        if ($method == 'POST') $dokumenController->store();
        break;
    case 'dokumen/edit':
        if ($method == 'GET') $dokumenController->edit($_GET['id']);
        if ($method == 'POST') $dokumenController->update($_GET['id']);
        break;
    case 'dokumen/delete':
        $dokumenController->delete($_GET['id']);
        break;
    case 'dokumen/export':
        $dokumenController->export();
        break;
    default:
        echo "404 - Halaman tidak ditemukan";
        break;
}
?>