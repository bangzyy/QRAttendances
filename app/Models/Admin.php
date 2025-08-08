<?php
require_once '../config/database.php';

class Admin
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll()
    {
        $stmt = $this->conn->query("SELECT * FROM admin");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM admin WHERE id_admin = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO admin (nama, username, password, email, golongan, nip, avatar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['nama'],
            $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['email'],
            $data['golongan'],
            $data['nip'],
            $data['avatar']
        ]);
    }

    public function update($id, $data)
    {
        $params = [
            $data['nama'],
            $data['username'],
            $data['email'],
            $data['golongan'],
            $data['nip'],
            $data['avatar']
        ];

        $query = "UPDATE admin SET 
            nama = ?, 
            username = ?, 
            email = ?, 
            golongan = ?, 
            nip = ?, 
            avatar = ?";

        if (!empty($data['password'])) {
            $query .= ", password = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $query .= " WHERE id_admin = ?";
        $params[] = $id;

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM admin WHERE id_admin = ?");
        $stmt->execute([$id]);
    }
}
?>
