<?php
require_once '../config/database.php';

class KepalaSekolah {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM kepala_sekolah WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
