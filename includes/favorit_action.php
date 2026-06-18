<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'login_required']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$destinasi_id = $input['destinasi_id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Cek sudah ada belum
$cek = $pdo->prepare("SELECT id FROM favorit WHERE user_id = ? AND destinasi_id = ?");
$cek->execute([$user_id, $destinasi_id]);
$ada = $cek->fetch();

if($ada) {
    // Hapus dari favorit
    $pdo->prepare("DELETE FROM favorit WHERE user_id = ? AND destinasi_id = ?")->execute([$user_id, $destinasi_id]);
    echo json_encode(['status' => 'removed']);
} else {
    // Tambah ke favorit
    $pdo->prepare("INSERT INTO favorit (user_id, destinasi_id) VALUES (?, ?)")->execute([$user_id, $destinasi_id]);
    echo json_encode(['status' => 'saved']);
}
?>