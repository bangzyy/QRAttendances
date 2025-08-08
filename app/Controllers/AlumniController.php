<?php

require_once '../app/Models/Alumni.php';
require_once '../app/Models/Siswa.php';
require_once '../app/Models/Tabungan.php';
require_once '../config/database.php';
class AlumniController
{
     private $model;

    public function __construct() {
        $this->model = new Alumni();
    }

    private function cekAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: /project_akhir_admin_crud/public/login.php");
            exit;
        }
    }
   public function index() {
    // $this->cekAdmin(); 
    $alumniModel = new Alumni();
    $tabunganModel = new Tabungan();

    $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $currentPage = $page;

    $offset = ($page - 1) * $limit;

    $keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'angkatan';

    $totalData = $alumniModel->countFiltered($keyword);
    $totalPage = ceil($totalData / $limit);

    $data = $alumniModel->getPaginated($keyword, $sort, $limit, $offset);

    foreach ($data as &$a) {
        $saldo = $tabunganModel->getSaldoTerakhir($a['id_siswa_lama']);
        $a['saldo_terakhir'] = $saldo ? $saldo['saldo'] : 0;
    }

    include '../app/Views/admin/alumni/index.php';
}


}
