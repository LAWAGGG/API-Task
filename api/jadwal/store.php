<?php
header('Content-Type: application/json');

include('helper.php');

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    include("../../connect.php");

    $input = json_decode(file_get_contents("php://input"));
    
    $nama = $input->nama;
    $guru = $input->guru;
    $jam = $input->jam;

    if ($nama == "" || $guru == "" || $jam == "") {
        $array_api = response_json(400, "content not null");
    } else {
        $store = $connect->query("INSERT INTO jadwal (nama, guru, jam) VALUES ('$nama', '$guru', '$jam')");
        $fetch = $store->fetch_assoc();
        $array_api = response_json(200, "Berhasil");
    }
} else {
    $array_api = response_json(405, 'Method not allowed');
}

echo json_encode($array_api);
