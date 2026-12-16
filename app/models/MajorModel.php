<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    // Lấy danh sách ngành (có tìm kiếm theo mã hoặc tên ngành), kèm số lớp thuộc ngành
    public function all($keyword = null) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT m.*, (SELECT COUNT(*) FROM classes c WHERE c.major_code = m.major_code) AS class_count
                FROM majors m";
        if ($keyword) {
            $sql .= " WHERE m.major_code LIKE :kw1 OR m.major_name LIKE :kw2";
        }
        $sql .= " ORDER BY m.major_name ASC";
        $stmt = $pdo->prepare($sql);
        if ($keyword) {
            $stmt->bindValue(':kw1', "%$keyword%", PDO::PARAM_STR);
            $stmt->bindValue(':kw2', "%$keyword%", PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :code LIMIT 1");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    public function create($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO majors (major_code, major_name) VALUES (:code, :name)");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function update($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE majors SET major_name = :name WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function delete($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Đếm số lớp thuộc ngành (dùng để chặn xóa ngành còn lớp)
    public function countClasses($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
}
