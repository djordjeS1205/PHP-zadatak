<?php

class UserController
{
    public function __construct(private UserRepository $repo, private PDO $db) {}

    public function register(): void
    {
        header("Content-Type: application/json; charset=utf-8");

        $raw = file_get_contents("php://input");
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON"], JSON_UNESCAPED_UNICODE);
            return;
        }

        $firstname   = trim($data["firstname"] ?? "");
        $lastname    = trim($data["lastname"] ?? "");
        $email       = trim($data["email"] ?? "");
        $phone       = trim($data["phone"] ?? "");
        $username    = trim($data["username"] ?? "");
        $password    = (string)($data["password"] ?? "");
        $city        = trim($data["city"] ?? "");
        $postal_code = trim($data["postal_code"] ?? "");
        $address     = trim($data["address"] ?? "");

        $errors = [];

        if (mb_strlen($firstname) < 2) $errors["firstname"] = "Minimum 2 characters.";
        if (mb_strlen($lastname) < 2)  $errors["lastname"]  = "Minimum 2 characters.";

        if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Valid email is required.";
        } elseif ($this->repo->emailExists($email)) {
            $errors["email"] = "Email exist.";
        }

        $phoneClean = preg_replace("/\s+/", "", $phone);
        if ($phoneClean === "" || !preg_match("/^\+?[0-9]{8,15}$/", $phoneClean)) {
            $errors["phone"] = "Phone must be 8-15 digits (optional +).";
        }

        if ($username === "" || mb_strlen($username) < 3) {
            $errors["username"] = "Minimum 3 characters.";
        } elseif (!preg_match("/^[a-zA-Z0-9._]+$/", $username)) {
            $errors["username"] = "Allowed: letters, numbers, dot, underscore.";
        } elseif ($this->repo->usernameExists($username)) {
            $errors["username"] = "Username exist.";
        }

        if ($password === "" || strlen($password) < 8) {
            $errors["password"] = "Password must be at least 8 characters!!!";
        }

        if ($city === "") $errors["city"] = "City is required.";
        if ($postal_code === "") $errors["postal_code"] = "Postal code is required.";
        if (mb_strlen($address) < 5) $errors["address"] = "Address minimum 5 characters.";

        if (!empty($errors)) {
            http_response_code(422);
            echo json_encode(["error" => "Validation failed", "fields" => $errors], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            return;
        }

        try {
            $this->db->beginTransaction();

            $userId = $this->repo->createUser([
                "firstname" => $firstname,
                "lastname"  => $lastname,
                "phone"     => $phoneClean,
                "email"     => $email,
            ]);

            $this->repo->createRegistration([
                "user_id"       => $userId,
                "username"      => $username,
                "password_hash" => password_hash($password, PASSWORD_BCRYPT),
                "city"          => $city,
                "postal_code"   => $postal_code,
                "address"       => $address,
            ]);

            $this->db->commit();

            echo json_encode([
                "success" => true,
                "user_id" => $userId,
                "data" => [
                    "firstname" => $firstname,
                    "lastname"  => $lastname,
                    "email"     => $email,
                    "phone"     => $phoneClean,
                    "username"  => $username,
                    "city"      => $city,
                    "postal_code" => $postal_code,
                    "address"   => $address
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        } catch (Throwable $e) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(["error" => "Server error"], JSON_UNESCAPED_UNICODE);
        }
    }
}
