<?php
header("Content-Type: application/json");

function base64url_encode($data){
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

$headers = getallheaders();
$auth = $headers["Authorization"] ?? "";

if(!$auth){
    http_response_code(401);
    echo json_encode(["error" => "Token kosong"]);
    exit;
}

$token = str_replace("Bearer ","",$auth);
$parts = explode(".",$token);

if(count($parts) !== 3){
    http_response_code(401);
    echo json_encode(["error" => "Format token tidak valid"]);
    exit;
}

list($h,$p,$s) = $parts;
$secret = "jwtsecret_konter_pulsa";

$verify = base64url_encode(
    hash_hmac("sha256", "$h.$p", $secret, true)
);

if(!hash_equals($verify, $s)){
    http_response_code(401);
    echo json_encode(["error" => "Signature token salah"]);
    exit;
}

$data = json_decode(base64_decode(strtr($p, '-_', '+/')), true);

if($data["exp"] < time()){
    http_response_code(401);
    echo json_encode(["error" => "Token expired"]);
    exit;
}

$GLOBALS["user"] = $data;

/* ===== ROLE FUNCTIONS ===== */

// Hanya Owner Konter
function onlyOwner(){
    if($GLOBALS["user"]["role"] !== "owner"){
        http_response_code(403);
        echo json_encode(["error" => "Akses hanya untuk owner konter"]);
        exit;
    }
}

// Owner atau Staff
function ownerOrStaff(){
    if(!in_array($GLOBALS["user"]["role"], ["owner","staff"])){
        http_response_code(403);
        echo json_encode(["error" => "Akses ditolak"]);
        exit;
    }
}

// Staff atau Customer
function staffOrCustomer(){
    if(!in_array($GLOBALS["user"]["role"], ["staff","customer"])){
        http_response_code(403);
        echo json_encode(["error" => "Akses ditolak"]);
        exit;
    }
}

// Semua role
// Semua user termasuk kasir (read-only)
function allUser(){
    if(!in_array($GLOBALS["user"]["role"], ["owner","staff","customer","kasir"])){
        http_response_code(403);
        echo json_encode(["error" => "Role tidak dikenali"]);
        exit;
    }
}
