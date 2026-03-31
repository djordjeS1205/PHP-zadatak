<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class ApiClient
{
    public function __construct(
        private string $baseUrl,
        private string $apiKey
    ) {}

    public function register(array $payload): array
    {
        $ch = curl_init($this->baseUrl . "/index.php?route=register");

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "X-API-KEY: " . $this->apiKey
            ],
        ]);

        $body = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($body === false) {
            $err = curl_error($ch);
            curl_close($ch);
            return ["http" => 0, "error" => $err];
        }

        curl_close($ch);

        $decoded = json_decode($body, true);

        return [
            "http" => $http,
            "raw"  => $body,
            "json" => $decoded
        ];
    }
}

$client = new ApiClient("http://localhost:8081/api", "MOJ_TAJNI_KLJUC");

$response = $client->register([
    "firstname" => "Lazar",
    "lastname" => "Sreckovic",
    "email" => "lSreckovic@gmail.com",
    "phone" => "+38161234577",
    "username" => "laza1234",
    "password" => "laza1234",
    "city" => "Trstenik",
    "postal_code" => "37240",
    "address" => "Vuka Karadzica 2"
]);
//http://localhost:8081/api/clientRegister.php

header("Content-Type: application/json; charset=utf-8");
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
