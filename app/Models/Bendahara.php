<?php
require_once '../config/database.php';

class Bendahara
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll()
    {
        $stmt = $this->conn->query("SELECT * FROM bendahara");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM bendahara WHERE id_bendahara = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO bendahara (nama_bendahara, username, password, email, avatar) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['nama_bendahara'],
            $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['email'],
            $data['avatar']
        ]);
    }

    public function update($id, $data)
{
    $params = [
        $data['nama_bendahara'],
        $data['username'],
        $data['email'],
        $data['avatar']
    ];

    $query = "UPDATE bendahara SET 
        nama_bendahara = ?, 
        username = ?, 
        email = ?, 
        avatar = ?";

    // Cek kalau password tidak kosong, baru update
    if (!empty($data['password'])) {
        $query .= ", password = ?";
        $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
    }

    $query .= " WHERE id_bendahara = ?";
    $params[] = $id;

    $stmt = $this->conn->prepare($query);
    $stmt->execute($params);
}


    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM bendahara WHERE id_bendahara = ?");
        $stmt->execute([$id]);
    }
}
?>
