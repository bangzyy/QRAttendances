<?php
require_once '../config/database.php';

class Guru {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM guru");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id) {
    $stmt = $this->conn->prepare("SELECT * FROM guru WHERE id_guru = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function insert($data) {
       $stmt = $this->conn->prepare("INSERT INTO guru 
            (nip, nama_guru, kelompok, username, password, email, avatar,no_hp, alamat, rt, rw, kecamatan, kode_pos, jenis_kelamin) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nip'],
            $data['nama_guru'],
            $data['kelompok'],
            $data['username'],
            $data['password'],
            $data['email'],
            $data['avatar'],
            $data['no_hp'],
            $data['alamat'],
            $data['rt'],
            $data['rw'],
            $data['kecamatan'],
            $data['kode_pos'],
            $data['jenis_kelamin']
        ]);
    }
    public function update($id, $data)
{
      $sql = "UPDATE guru SET 
                    nip = :nip,
                    nama_guru = :nama_guru,
                    kelompok = :kelompok,
                    username = :username,
                    password = :password,
                    email = :email,
                    avatar = :avatar,
                    no_hp = :no_hp,
                    alamat = :alamat,
                    rt = :rt,
                    rw = :rw,
                    kecamatan = :kecamatan,
                    kode_pos = :kode_pos,
                    jenis_kelamin = :jenis_kelamin
                WHERE id_guru = :id_guru";

    $stmt = $this->conn->prepare($sql);
     $stmt->execute([
            ':nip'           => $data['nip'],
            ':nama_guru'     => $data['nama_guru'],
            ':kelompok'      => $data['kelompok'],
            ':username'      => $data['username'],
            ':password'      => $data['password'],
            ':email'         => $data['email'],
            ':avatar'        => $data['avatar'],
            ':no_hp'        => $data['no_hp'],
            ':alamat'        => $data['alamat'],
            ':rt'            => $data['rt'],
            ':rw'            => $data['rw'],
            ':kecamatan'     => $data['kecamatan'],
            ':kode_pos'      => $data['kode_pos'],
            ':jenis_kelamin' => $data['jenis_kelamin'],
            ':id_guru'       => $id
        ]);
}

    public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM guru WHERE id_guru = ?");
    return $stmt->execute([$id]);
}
}
?>
