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

if ($_SERVER['REQUEST_METHOD'] == "DELETE") {

    include "../../connect.php";

    if (isset($_GET['id'])) {

        $id = $_GET['id'];

        if ($id != "") {

            $read = $connect->query("SELECT * FROM users WHERE id = '$id'");

            $target = $read->fetch_assoc();

            if ($target) {
                
                $destroy = $connect->query("DELETE FROM users WHERE id = '$id'");
    
                $array_api = response(200, "Berhasil Menghapus Target Belajar Mandiri dengan ID $id.");
            } 
            
            else {
                $array_api = response(404, "Gagal Menghapus Target Belajar Mandiri, data tidak ditemukan.");
            }
        }

        else {
            $array_api = response(400, "Gagal Menghapus Target Belajar Mandiri, ID tidak boleh kosong");
        }

    }

    else {
        $array_api = response(400, "Gagal Menghapus Target Belajar Mandiri, ID tidak ditemukan");
    }

} else {

    $array_api = response(405, "Gagal Menghapus Target Belajar Mandiri, Method Tidak Didukung");

}

echo json_encode($array_api);

?>