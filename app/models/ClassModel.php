<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    // Lấy danh sách lớp, có thể tìm kiếm theo mã/tên lớp và lọc theo ngành, kèm sĩ số
    public function all($keyword = null, $major_code = null) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name,
                       (SELECT COUNT(*) FROM students s WHERE s.class_code = c.class_code) AS student_count
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code";
        $where = [];
        if ($keyword) {
            $where[] = "(c.class_code LIKE :kw1 OR c.class_name LIKE :kw2)";
        }
        if ($major_code) {
            $where[] = "c.major_code = :major_code";
        }
        if ($where) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        if ($keyword) {
            $stmt->bindValue(':kw1', "%$keyword%", PDO::PARAM_STR);
            $stmt->bindValue(':kw2', "%$keyword%", PDO::PARAM_STR);
        }
        if ($major_code) {
            $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    public function create($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO classes (class_code, class_name, major_code) VALUES (:code, :name, :major)");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function update($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE classes SET class_name = :name, major_code = :major WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function delete($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Đếm số sinh viên trong lớp (dùng để chặn xóa lớp còn sinh viên)
    public function countStudents($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
}
