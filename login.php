<?php
header("Content-Type: application/json");

function base64url_encode($data){
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

$data = json_decode(file_get_contents("php://input"), true);
$users = json_decode(file_get_contents("data/users.json"), true);

$username = $data["username"] ?? "";
$password = $data["password"] ?? "";

foreach($users as $user){
    if($user["username"] === $username && $user["password"] === $password){

        $header = base64url_encode(json_encode([
            "alg" => "HS256",
            "typ" => "JWT"
        ]));

        $payload = base64url_encode(json_encode([
            "username" => $user["username"],
            "role" => $user["role"],
            "exp" => time() + 3600
        ]));

        $secret = "jwtsecret_konter_pulsa";

        $signature = base64url_encode(
            hash_hmac("sha256", "$header.$payload", $secret, true)
        );

        echo json_encode([
            "token" => "$header.$payload.$signature"
        ]);
        exit;
    }
}

http_response_code(401);
echo json_encode(["error" => "Login gagal"]);
