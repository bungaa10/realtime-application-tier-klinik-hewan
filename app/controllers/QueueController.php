<?php
require_once __DIR__ . '/../models/Queue.php';

class QueueController extends Controller {

    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $queueModel = new Queue($db);
        $this->service = new QueueService($queueModel);
    }

    // ================= GET ALL =================
    public function index() {
        try {
            $result = $this->service->getAll();
            $this->success($result, 'Data antrian berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data antrian: ' . $e->getMessage(), 500);
        }
    }

    // ================= GET BY ID =================
    public function show($id) {
        try {
            $result = $this->service->getById((int)$id);
            if ($result) {
                $this->success($result, 'Data antrian ditemukan');
            } else {
                $this->error('Data antrian tidak ditemukan', 404);
            }
        } catch (Exception $e) {
            $this->error('Gagal mengambil data antrian: ' . $e->getMessage(), 500);
        }
    }

    // ================= CREATE =================
    public function create() {
        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Data JSON tidak valid', 400);
        }

        try {
            $created = $this->service->create($input);

            // 🔔 NOTIFY REALTIME
            $this->notifyWebSocket('QUEUE_ADD', $created);

            $this->success($created, 'Antrian berhasil ditambahkan', 201);
        } catch (Exception $e) {
            $this->error('Error saat menambahkan antrian: ' . $e->getMessage(), 500);
        }
    }

    // ================= UPDATE =================
    public function update($id) {
        if (!$id || !is_numeric($id)) {
            $this->error('ID antrian tidak valid', 400);
        }

        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Data JSON tidak valid', 400);
        }

        try {
            $updated = $this->service->update((int)$id, $input);

            // 🔔 NOTIFY REALTIME
            $this->notifyWebSocket('QUEUE_UPDATE', $updated);

            $this->success(null, 'Data antrian berhasil diperbarui');
        } catch (Exception $e) {
            $this->error('Error saat memperbarui antrian: ' . $e->getMessage(), 500);
        }
    }

    // ================= DELETE =================
    public function delete($id) {
        if (!$id || !is_numeric($id)) {
            $this->error('ID antrian tidak valid', 400);
        }

        try {
            $this->service->delete((int)$id);

            // 🔔 NOTIFY REALTIME
            $this->notifyWebSocket('QUEUE_DELETE', ['id' => (int)$id]);

            $this->success(null, 'Antrian berhasil dihapus');
        } catch (Exception $e) {
            $this->error('Error saat menghapus antrian: ' . $e->getMessage(), 500);
        }
    }

    // ================= WEBSOCKET NOTIFY =================
    private function notifyWebSocket($event, $data) {
        $payload = json_encode([
            'event' => $event,
            'data'  => $data
        ]);

        $ch = curl_init("http://localhost:3000/notify");
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => $payload
        ]);
        curl_exec($ch);
        curl_close($ch);
    }
}
