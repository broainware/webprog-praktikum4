<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan. Gunakan POST."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';

$database = new Database();
$db = $database->getConnection();
$mahasiswa = new Mahasiswa($db);


$data = json_decode(file_get_contents("php://input"));

// Validasi
if (!empty($data->id)) {
    $mahasiswa->id = $data->id;

    if ($mahasiswa->delete()) {
        http_response_code(200);
        echo json_encode(array("message" => "Data penghuni asrama berhasil dihapus."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Gagal menghapus data dari database."));
    }
} else {
    // Jika ID tidak dikirim
    http_response_code(400);
    echo json_encode(array("message" => "Gagal menghapus. ID harus disertakan."));
}
?>