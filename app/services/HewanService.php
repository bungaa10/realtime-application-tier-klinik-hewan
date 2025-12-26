<?php

class HewanService {

    private $hewan; // DAO / Model

    public function __construct(Hewan $hewan) {
        $this->hewan = $hewan;
    }

    // ================= GET ALL =================
    public function getAll() {
        $stmt = $this->hewan->getAll();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ================= GET BY idHewan =================
    public function getByidHewan(int $idHewan) {
        $this->hewan->idHewan = $idHewan;
        return $this->hewan->getByidHewan();
    }

    // ================= CREATE =================
    public function create(array $input) {
        $this->validHewanateRequired($input, ['nama', 'jenis', 'umur', 'pemilik']);
        $input = $this->sanitize($input);

        $this->hewan->nama     = $input['nama'];
        $this->hewan->jenis    = $input['jenis'];
        $this->hewan->umur     = $input['umur'];
        $this->hewan->pemilik  = $input['pemilik'];

        if ($this->hewan->create()) {
            $createdData = [
                'idHewan'       => $this->hewan->idHewan,
                'nama'     => $this->hewan->nama,
                'jenis'    => $this->hewan->jenis,
                'umur'     => $this->hewan->umur,
                'pemilik'  => $this->hewan->pemilik,
            ];

            // 🔔 realtime (optional)
            $this->notifyRealTime('HEWAN_CREATED', $createdData);

            return $createdData;
        }

        throw new Exception('Gagal menambahkan data hewan');
    }

    // ================= UPDATE =================
    public function update(int $idHewan, array $input) {
        $this->validHewanateRequired($input, ['nama', 'jenis', 'umur', 'pemilik']);
        $input = $this->sanitize($input);

        $this->hewan->idHewan       = $idHewan;
        $this->hewan->nama     = $input['nama'];
        $this->hewan->jenis    = $input['jenis'];
        $this->hewan->umur     = $input['umur'];
        $this->hewan->pemilik  = $input['pemilik'];

        if (!$this->hewan->update()) {
            throw new Exception('Gagal memperbarui data hewan atau data tidHewanak ditemukan');
        }

        $this->notifyRealTime('HEWAN_UPDATED', ['idHewan' => $idHewan]);
    }

    // ================= DELETE =================
    public function delete(int $idHewan) {
        $this->hewan->idHewan = $idHewan;

        if (!$this->hewan->delete()) {
            throw new Exception('Gagal menghapus data hewan atau data tidHewanak ditemukan');
        }

        $this->notifyRealTime('HEWAN_DELETED', ['idHewan' => $idHewan]);
    }

    // ================= UTIL =================
    private function validHewanateRequired(array $input, array $requiredFields): void {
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
