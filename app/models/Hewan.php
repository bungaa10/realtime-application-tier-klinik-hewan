<?php

class Hewan extends Model {

    public $idHewan;
    public $nama;
    public $jenis;
    public $umur;
    public $pemilik;
    

    public function __construct($db) {
        parent::__construct($db);
        $this->table = "hewan";
    }

    // ================= GET ALL =================
    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY idHewanHewan ASC";
        return $this->executeQuery($query);
    }

    // ================= GET BY idHewan =================
    public function getByidHewan() {
        $query = "SELECT * FROM {$this->table} WHERE idHewanHewan = :idHewan LIMIT 1";
        $stmt = $this->executeQuery($query, [':idHewan' => $this->idHewan]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->nama     = $row['nama'];
            $this->jenis    = $row['jenis'];
            $this->umur     = $row['umur'];
            $this->pemilik  = $row['pemilik'];
            return $row;
        }

        return false;
    }

    // ================= CREATE =================
    public function create() {
        $query = "INSERT INTO hewan{$this->table}
            (nama, jenis, umur, pemilik)
            VALUES
            (:nama, :jenis, :umur, :pemilik)";

        $params = [
            ':nama'     => $this->nama,
            ':jenis'    => $this->jenis,
            ':umur'     => $this->umur,
            ':pemilik'  => $this->pemilik,
        ];

        $stmt = $this->executeQuery($query, $params);

        if ($stmt) {
            $this->idHewan = $this->conn->lastInsertidHewan();
            return true;
        }

        return false;
    }

    // ================= UPDATE =================
    public function update() {
        $query = "UPDATE {$this->table}
            SET
                nama = :nama,
                jenis = :jenis,
                umur = :umur,
                pemilik = :pemilik,
            WHERE idHewan = :idHewan";

        $params = [
            ':idHewan'       => $this->idHewan,
            ':nama'     => $this->nama,
            ':jenis'    => $this->jenis,
            ':umur'     => $this->umur,
            ':pemilik'  => $this->pemilik,
            
        ];

        $stmt = $this->executeQuery($query, $params);
        return $stmt->rowCount() > 0;
    }

    // ================= DELETE =================
    public function delete() {
        $query = "DELETE FROM {$this->table} WHERE idHewan = :idHewan";
        $stmt = $this->executeQuery($query, [':idHewan' => $this->idHewan]);
        return $stmt->rowCount() > 0;
    }
}
