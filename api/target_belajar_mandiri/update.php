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

if ($_SERVER['REQUEST_METHOD'] == "PUT") {

    include "../../connect.php";

    if (isset($_GET['id'])) {

        $id = $_GET['id'];

        if ($id != "") {

            $read = $connect->query("SELECT * FROM users WHERE id = '$id'");
            $target = $read->fetch_assoc();

            if ($target) {
                
                $input = json_decode(file_get_contents("php://input"));

                $judul = $input->judul;
                $deskripsi = $input->deskripsi;
                $tanggal = $input->tanggal;

                if ($judul != "" && $deskripsi != "" && $tanggal != "") {

                    if ($tanggal == date('Y-m-d', strtotime($tanggal))) {

                        $update = $connect->query("UPDATE users SET mata_pelajaran = '$judul', deskripsi_belajar = '$deskripsi', tanggal = '$tanggal' WHERE id = '$id'");
        
                        $array_api = response(200, "Berhasil mengupdate Target Belajar Mandiri dengan ID $id: $judul");
                    } else {
                        $array_api = response(400, "Format tanggal tidak valid, gunakan format Years-Month-Day. Contoh: 2025-02-25");
                    }

                } else {
                    $array_api = response(400, "Semua input harus diisi");
                }

            } else {
                $array_api = response(404, "Gagal Update, Target Belajar Mandiri tidak ditemukan.");
            }
        } else {
            $array_api = response(400, "Gagal Update, ID tidak boleh kosong");
        }

    } else {
        $array_api = response(400, "Gagal Update, ID tidak ditemukan");
    }

} else {
    $array_api = response(405, "Gagal Update, Method Tidak Didukung");
}

echo json_encode($array_api);

?>