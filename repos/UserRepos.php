<?php

class UserRepository
{
    public function __construct(private PDO $db) {}

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([":email" => $email]);
        return (bool)$stmt->fetchColumn();
    }

    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM user_registration WHERE username = :u LIMIT 1");
        $stmt->execute([":u" => $username]);
        return (bool)$stmt->fetchColumn();
    }

    public function createUser(array $u): int
    {
        $sql = "INSERT INTO users (firstname, lastname, phone, email, dateCreate, dateEdit)
                VALUES (:firstname, :lastname, :phone, :email, NOW(), NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ":firstname" => $u["firstname"],
            ":lastname"  => $u["lastname"],
            ":phone"     => $u["phone"],
            ":email"     => $u["email"],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function createRegistration(array $r): void
    {
        $sql = "INSERT INTO user_registration
                (user_id, username, password_hash, city, postal_code, address, dateCreate, dateEdit)
                VALUES (:user_id, :username, :password_hash, :city, :postal_code, :address, NOW(), NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ":user_id"        => $r["user_id"],
            ":username"       => $r["username"],
            ":password_hash"  => $r["password_hash"],
            ":city"           => $r["city"],
            ":postal_code"    => $r["postal_code"],
            ":address"        => $r["address"],
        ]);
    }
}
