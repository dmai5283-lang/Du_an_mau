<?php
require_once __DIR__ . '/BaseModel.php';
class UserModel
{
    public $conn;
    public function __construct()
    {
        $db = new BaseModel();
        $this->conn = $db->getConnection();
    }

    public function findUserName($username, $email)
    {
        $sql = "
            SELECT * FROM users 
            WHERE username = :username OR email = :email
            LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue('username', $username);
        $stmt->bindValue('email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findById($id)
    {
        $sql = "
            SELECT id, username, email, phonenumber, role, created_at
            FROM users
            WHERE id = :id
            LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getAllUsers()
    {
        $sql = "
            SELECT id, username, email, phonenumber, role, created_at
            FROM users
            WHERE role = 'user'
            ORDER BY created_at DESC, id DESC
        ";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function createUser($username, $email, $passwordHash, $phonenumber)
    {
        $sql = "
            INSERT INTO `users`(`username`, `email`, `password`, `phonenumber`, `role`, `created_at`) VALUES (:username, :email, :password, :phonenumber, 'user', NOW())
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'phonenumber' => $phonenumber,
            'password' => $passwordHash,
        ]);
    }
}