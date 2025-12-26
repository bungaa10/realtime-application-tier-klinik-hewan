<?php
require_once __DIR__ . '/../models/Hewan.php';

class HewanController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $HewanModel = new Hewan($db);
        $this->service = new HewanService($HewanModel);
    }

    public function index() {
        try {
            $result = $this->service->getAll();
            $this->success($result, 'Data Hewan hewan berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data Hewan: ' . $e->getMessage(), 500);
        }
    }

    public function show($idHewan) {
        try {
            $result = $this->service->getByidHewan((int)$idHewan);
            if ($result) {
                $this->success($result, 'Data Hewan hewan ditemukan');
            } else {
                $this->error('Data Hewan hewan tidHewanak ditemukan', 404);
            }
        } catch (Exception $e) {
            $this->error('Gagal mengambil data Hewan: ' . $e->getMessage(), 500);
        }
    }

    public function create() {
        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Data JSON tidak valid', 400);
        }
        try {
            $created = $this->service->create($input);
            $this->success($created, 'Hewan berhasil ditambahkan', 201);
        } catch (Exception $e) {
            $this->error('Error saat menambahkan Hewan: ' . $e->getMessage(), 500);
        }
    }

    public function update($idHewan) {
        if (!$idHewan || !is_numeric($idHewan)) {
            $this->error('idHewan Hewan tidHewanak validHewan', 400);
        }
        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Data JSON tidHewanak validHewan', 400);
        }
        try {
            $this->service->update((int)$idHewan, $input);
            $this->success(null, 'Data Hewan hewan berhasil diperbarui');
        } catch (Exception $e) {
            $this->error('Error saat memperbarui Hewan: ' . $e->getMessage(), 500);
        }
    }

    public function delete($idHewan) {
        if (!$idHewan || !is_numeric($idHewan)) {
            $this->error('idHewan Hewan tidHewanak validHewan', 400);
        }
        try {
            $this->service->delete((int)$idHewan);
            $this->success(null, 'Hewan hewan berhasil dihapus');
        } catch (Exception $e) {
            $this->error('Error saat menghapus Hewan: ' . $e->getMessage(), 500);
        }
    }
}
