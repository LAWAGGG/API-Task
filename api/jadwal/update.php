<?php
header('Content-Type: application/json');

include("helper.php");

if ($_SERVER["REQUEST_METHOD"] == 'PUT') {
    include("../../connect.php");


    if (isset($_GET['id'])) {
        if ($_GET['id'] != "") {
            $id = $_GET['id'];

            $search_id = $connect->query("SELECT * FROM jadwal WHERE id = '$id'");
            $jadwal = $search_id->fetch_assoc();

            if ($jadwal == null) {
                $api = response_json(404, "id not found");
            } else {
                $input = json_decode(file_get_contents("php://input"));

                $nama = $input->nama;
                $guru = $input->guru;
                $jam = $input->jam;

                if ($nama == "" || $guru == "" || $jadwal == "") {
                    $api = response_json(400, "content not null");
                } else {
                    $update = $connect->query("UPDATE jadwal SET nama = '$nama', guru = '$guru', jam = '$jam' WHERE id  = '$id'");
                    $api = response_json(200, " update Berhasil");
                }
            }
        } else {
            $api = response_json(400, "id not null");
        }
    } else {
        $api = response_json(400, "id not inputted yet");
    }
} else {
    $api = response_json(405, "method not allowed");
}

echo json_encode($api);
