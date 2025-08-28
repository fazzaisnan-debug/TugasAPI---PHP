<?php 

header("content-type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: *");
header("Access-Control-Allow-Headers: *");

if ($_SERVER['REQUEST_METHOD'] == "OPTIONS") {
    http_response_code(200);
    exit(0);
}

include("helper.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    include "../../connect.php";

    // ambil data dari body JSON
    $input = json_decode(file_get_contents("php://input"));

    $judul = $input->judul;
    $deskripsi = $input->deskripsi;
    $tanggal = $input->tanggal;

    if ($judul != "" && $deskripsi != "" && $tanggal != "") {

        if ($tanggal == date('Y-m-d', strtotime($tanggal))) {
            
            $store = $connect->query("INSERT INTO users(mata_pelajaran, deskripsi_belajar, tanggal) VALUES ('$judul', '$deskripsi', '$tanggal')");
        
            $array_api = response(200, "Berhasil menambahkan Target Belajar Mandiri");
        }
        else {
            $array_api = response(400, "Format tanggal tidak valid, gunakan format Years-Month-Day. Contoh: 2025-02-25");
        }
    } 
    else {
        $array_api = response(400, "Semua input harus diisi");
    }

} else {

    $array_api = response(405, "Metode Tidak Didukung");

}

echo json_encode($array_api);

?>