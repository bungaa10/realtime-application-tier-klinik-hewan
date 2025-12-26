<?php

class QueueService {

    private $queue;

    public function __construct(Queue $queue) {
        $this->queue = $queue;
    }

    // ================= GET ALL =================
    public function getAll() {
        $stmt = $this->queue->getAll();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ================= GET BY ID =================
    public function getById(int $id) {
        $this->queue->id = $id;
        return $this->queue->getById();
    }

    // ================= CREATE =================
    public function create(array $input) {
        $this->validateRequired($input, ['namaHewan', 'status']);
        $input = $this->sanitize($input);

        $this->queue->namaHewan = $input['namaHewan'];
        $this->queue->status    = $input['status'];

        $created = $this->queue->create();
        if (!$created) {
            throw new Exception('Gagal menambahkan antrian');
        }

        $this->notifyRealTime('QUEUE_ADD', $created);
        return $created;
    }

    // ================= UPDATE =================
    public function update(int $id, array $input) {
        $this->validateRequired($input, ['status']);
        $input = $this->sanitize($input);

        $this->queue->id     = $id;
        $this->queue->status = $input['status'];

        if (!$this->queue->update()) {
            throw new Exception('Gagal memperbarui status antrian');
        }

        $this->notifyRealTime('QUEUE_UPDATE', [
            'id' => $id,
            'status' => $this->queue->status
        ]);
    }

    // ================= DELETE =================
    public function delete(int $id) {
        $this->queue->id = $id;

        if (!$this->queue->delete()) {
            throw new Exception('Gagal menghapus antrian');
        }

        $this->notifyRealTime('QUEUE_DELETE', ['id' => $id]);
    }

    // ================= UTIL =================
    private function validateRequired(array $input, array $requiredFields): void {
        $missing = [];
        foreach ($requiredFields as $field) {
            if (!isset($input[$field]) || trim($input[$field]) === '') {
                $missing[] = $field;
            }
        }
        if (!empty($missing)) {
            throw new Exception('Field wajib: ' . implode(', ', $missing));
        }
    }

    private function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    private function notifyRealTime(string $event, array $data): void {
        $payload = json_encode(['event' => $event, 'data' => $data]);

        $options = [
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/json\r\n",
                'content' => $payload,
                'timeout' => 3,
                'ignore_errors' => true
            ]
        ];

        @file_get_contents(
            'http://localhost:3000/notify',
            false,
            stream_context_create($options)
        );
    }
}
