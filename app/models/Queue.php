<?php

class Queue extends Model {

    public $id;
    public $namaHewan;
    public $status;

    public function __construct($db) {
        parent::__construct($db);
        $this->table = "antrian";
    }

    // ================= GET ALL =================
    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY id ASC";
        return $this->executeQuery($query);
    }

    // ================= GET BY ID =================
    public function getById() {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->executeQuery($query, [':id' => $this->id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->namaHewan = $row['nama_hewan'];
            $this->status    = $row['status'];
            return $row;
        }

        return false;
    }

    // ================= CREATE =================
    public function create() {
        $query = "INSERT INTO {$this->table}
            (nama_hewan, status)
            VALUES
            (:nama_hewan, :status)";

        $params = [
            ':nama_hewan' => $this->namaHewan,
            ':status'     => $this->status
        ];

        $stmt = $this->executeQuery($query, $params);

        if ($stmt) {
            $this->id = $this->conn->lastInsertId();
            return [
                'id' => $this->id,
                'namaHewan' => $this->namaHewan,
                'status' => $this->status
            ];
        }

        return false;
    }

    // ================= UPDATE =================
    public function update() {
        $query = "UPDATE {$this->table}
            SET
                nama_hewan = :nama_hewan,
                status = :status
            WHERE id = :id";

        $params = [
            ':id'         => $this->id,
            ':nama_hewan' => $this->namaHewan,
            ':status'     => $this->status
        ];

        $stmt = $this->executeQuery($query, $params);

        if ($stmt->rowCount() > 0) {
            return [
                'id' => $this->id,
                'namaHewan' => $this->namaHewan,
                'status' => $this->status
            ];
        }

        return false;
    }

    // ================= DELETE =================
    public function delete() {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->executeQuery($query, [':id' => $this->id]);
        return $stmt->rowCount() > 0;
    }
}
