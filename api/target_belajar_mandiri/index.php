<?php 

header("content-type: application/json; charset=utf-8");

// membolehkan domain untuk mengontrol akses. kalau pakai * berarti semua domain bisa akses
header("Access-Control-Allow-Origin: *");

include "helper.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {

    include "../../connect.php";

    $read = $connect->query("SELECT * FROM users");
    $data = $read->fetch_all(MYSQLI_ASSOC);

    $array_api = response(200, "Data Berhasil Ditampilkan", $data);
} else {

    $array_api = response(405, "Tidak Mendukung Method Ini");

}

echo json_encode($array_api);

?>