<?php
include_once __DIR__ . "/../config.php";

$key_file = __DIR__ . "/../../check-c.json";
$key = file_exists($key_file) ? json_decode(file_get_contents($key_file), true) : array("token" => "", "expired" => "no");

function generate_token(){
    $uniqid = md5(uniqid());
    $api_key = implode("-", str_split($uniqid, 5));
    return $api_key;
}

function change_token($token){
    global $key_file;
    $key = file_exists($key_file) ? json_decode(file_get_contents($key_file), true) : array();
    $key['token'] = $token;
    $key['expired'] = "no";
    file_put_contents($key_file, json_encode($key));
}

function generate_hmac_jwt($subject = "admin") {
    global $CONFIG;
    $secret = isset($CONFIG['jwt_secret']) ? $CONFIG['jwt_secret'] : 'cb_default_secret';
    $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
    $payload = json_encode(['sub' => $subject, 'iat' => time(), 'exp' => time() + (86400 * 30)]);

    $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

    $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $secret, true);
    $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

    return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
}

function verify_hmac_jwt($jwt_token) {
    global $CONFIG;
    $secret = isset($CONFIG['jwt_secret']) ? $CONFIG['jwt_secret'] : 'cb_default_secret';
    $token_parts = explode('.', $jwt_token);
    if (count($token_parts) !== 3) return false;

    $signature = str_replace(['-', '_'], ['+', '/'], $token_parts[2]);
    $signature_provided = base64_decode($signature);

    $valid_signature = hash_hmac('sha256', $token_parts[0] . "." . $token_parts[1], $secret, true);
    return hash_equals($valid_signature, $signature_provided);
}
?>