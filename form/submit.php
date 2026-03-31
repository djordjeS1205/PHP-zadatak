<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=utf-8");

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON"], JSON_UNESCAPED_UNICODE);
    exit;
}

$firstname = trim($data["firstname"] ?? "");
$lastname  = trim($data["lastname"] ?? "");
$gender    = trim($data["gender"] ?? "");
$birthYear = (int)($data["birthYear"] ?? 0);
$address   = trim($data["address"] ?? "");
$city      = trim($data["city"] ?? "");
$agree     = (int)($data["agree"] ?? 0);

if (mb_strlen($firstname) < 2) { http_response_code(422); echo json_encode(["error" => "Ime treba da ima minimum 2 slova."], JSON_UNESCAPED_UNICODE); exit; }
if (mb_strlen($lastname)  < 2) { http_response_code(422); echo json_encode(["error" => "Prezime treba da ima minimum 2 slova."], JSON_UNESCAPED_UNICODE); exit; }

if (!in_array($gender, ["M","Z"], true)) { http_response_code(422); echo json_encode(["error" => "Nevalidan pol."], JSON_UNESCAPED_UNICODE); exit; }

if ($birthYear < 1920 || $birthYear > 2010) { http_response_code(422); echo json_encode(["error" => "Godina mora biti 1920–2010."], JSON_UNESCAPED_UNICODE); exit; }

if (mb_strlen($address) < 5) { http_response_code(422); echo json_encode(["error" => "Adresa treba da ima minimum 5 karaktera."], JSON_UNESCAPED_UNICODE); exit; }

if ($city === "") { http_response_code(422); echo json_encode(["error" => "Grad je obavezan."], JSON_UNESCAPED_UNICODE); exit; }

if ($agree !== 1) { http_response_code(422); echo json_encode(["error" => "Potvrditi da su podaci tačni."], JSON_UNESCAPED_UNICODE); exit; }

try {
    $host = "localhost";
    $db   = "nbbaza";  
    $user = "root";
    $pass = "";

    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    $stmt = $pdo->prepare("
        INSERT INTO form_users (firstname, lastname, gender, birthYear, address, city)
        VALUES (:firstname, :lastname, :gender, :birthYear, :address, :city)
    ");

    $stmt->execute([
        ":firstname" => $firstname,
        ":lastname"  => $lastname,
        ":gender"    => $gender,
        ":birthYear" => $birthYear,
        ":address"   => $address,
        ":city"      => $city
    ]);

    
    echo json_encode([
        "success" => true,
        "data" => [
            "firstname" => $firstname,
            "lastname"  => $lastname,
            "gender"    => $gender,
            "birthYear" => $birthYear,
            "address"   => $address,
            "city"      => $city
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);


  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["error" => "Server error"], JSON_UNESCAPED_UNICODE);
}



