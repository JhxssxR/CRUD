<?php
<?php

require_once 'Database.php';

class StudentViolator {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    public function create($name, $sport, $age) {
        $stmt = $this->db->prepare("INSERT INTO studentviolators (name, sport, age) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $sport, $age);
        return $stmt->execute();
    }

    public function getAll() {
        $result = $this->db->query("SELECT * FROM studentviolators");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM studentviolators WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $name, $sport, $age) {
        $stmt = $this->db->prepare("UPDATE studentviolators SET name = ?, sport = ?, age = ? WHERE id = ?");
        $stmt->bind_param("ssii", $name, $sport, $age, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM studentviolators WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}