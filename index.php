<?php
header("Content-Type: application/json");

$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

if($uri === "/login"){
    require "login.php";
}
elseif($uri === "/produk"){
    require "produk.php";
}
else{
    http_response_code(404);
    echo json_encode(["error" => "Endpoint tidak ditemukan"]);
}
