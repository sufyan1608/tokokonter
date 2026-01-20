<?php
require "middleware.php";

$method = $_SERVER["REQUEST_METHOD"];
$file = "data/produk.json";
$produk = json_decode(file_get_contents($file), true);

/* ================= GET ================= */
if($method === "GET"){
    allUser(); // owner, staff, customer, kasir
    echo json_encode($produk);
}


/* ================= POST ================= */
elseif($method === "POST"){
    onlyOwner();

    $data = json_decode(file_get_contents("php://input"), true);

    $new = [
        "id" => count($produk) + 1,
        "nama" => $data["nama"],
        "stok" => $data["stok"],
        "harga" => $data["harga"]
    ];

    $produk[] = $new;
    file_put_contents($file, json_encode($produk, JSON_PRETTY_PRINT));

    echo json_encode(["message" => "Produk berhasil ditambahkan"]);
}

/* ================= PUT ================= */
elseif($method === "PUT"){
    ownerOrStaff();

    $data = json_decode(file_get_contents("php://input"), true);

    foreach($produk as &$p){
        if($p["id"] == $data["id"]){
            $p["stok"] = $data["stok"];
        }
    }

    file_put_contents($file, json_encode($produk, JSON_PRETTY_PRINT));
    echo json_encode(["message" => "Stok berhasil diupdate"]);
}

/* ================= DELETE ================= */
elseif($method === "DELETE"){
    onlyOwner();

    $data = json_decode(file_get_contents("php://input"), true);

    $produk = array_values(array_filter($produk, function($p) use ($data){
        return $p["id"] != $data["id"];
    }));

    file_put_contents($file, json_encode($produk, JSON_PRETTY_PRINT));
    echo json_encode(["message" => "Produk berhasil dihapus"]);
}

else{
    http_response_code(405);
    echo json_encode(["error" => "Method tidak diizinkan"]);
}
