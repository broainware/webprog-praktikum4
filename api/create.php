<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan."]);
    exit;
}


include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';


$database = new Database();
$db = $database->getConnection();


$mahasiswa = new Mahasiswa($db);


$data = json_decode(file_get_contents("php://input"));

// Validasi
if(
    !empty($data->npm) &&
    !empty($data->nama) &&
    !empty($data->kamar) &&
    !empty($data->jurusan)
) {
    
    $mahasiswa->npm = $data->npm;
    $mahasiswa->nama = $data->nama;
    $mahasiswa->kamar = $data->kamar; 
    $mahasiswa->jurusan = $data->jurusan;


    if($mahasiswa->create()) {
        http_response_code(201); 
        echo json_encode(array("message" => "Data penghuni asrama berhasil ditambahkan."));
    } else {
        http_response_code(503); 
        echo json_encode(array("message" => "Gagal menambahkan data ke database."));
    }
} else {
   
    http_response_code(400); 
    echo json_encode(array("message" => "Data tidak lengkap. Pastikan NPM, Nama, dan Kamar terisi."));
}
?>