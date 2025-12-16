<?php
require_once __DIR__ . '/vendor/autoload.php';
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);

$dotenv->load();

function createJWT($userId, $username) : string
{
    $secretKey = $_ENV['JWT'];
    $payload = [
        'iss' => 'your-website.com',
        'aud' => 'your-website.com',
        'iat' => time(),
        'exp' => time() + 3600,
    ];

    return Firebase\JWT\JWT::encode($payload, $secretKey, 'HS256');
}

function decodeJWT($jwt){
    try {
        $jwtSecret = $_ENV['JWT'];
        return Firebase\JWT\JWT::decode($jwt, $jwtSecret);
    } catch (Exception $e) {
        return $e->getMessage();
}
}
?>
