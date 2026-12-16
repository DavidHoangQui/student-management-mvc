<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
class ClassController {
    private $classModel;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $db = new DataBase();
        $this->classModel = new ClassModel($db);
        $this->majorModel = new MajorModel($db);
    }
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }
    private function redirectWithFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header("Location: index.php?action=classes");
        exit();
    }
    // Danh sách + tìm kiếm lớp (theo mã/tên lớp, lọc theo ngành)
    public function index() {
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $major_code = isset($_GET['major_code']) ? trim($_GET['major_code']) : '';
        $classList = $this->classModel->all($keyword, $major_code);
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/index.php';
    }
    public function create() {
        $this->requireAdmin();
        $error = '';
        $class = ['class_code' => '', 'class_name' => '', 'major_code' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_code'] = strtoupper(trim($_POST['class_code']));
            $class['class_name'] = trim($_POST['class_name']);
            $class['major_code'] = trim($_POST['major_code']);
            if ($class['class_code'] === '' || $class['class_name'] === '' || $class['major_code'] === '') {
                $error = "Vui lòng nhập đầy đủ thông tin lớp!";
            } elseif (mb_strlen($class['class_code']) > 15) {
                $error = "Mã lớp tối đa 15 ký tự!";
            } elseif ($this->classModel->findById($class['class_code'])) {
                $error = "Mã lớp này đã tồn tại!";
            } elseif (!$this->majorModel->findById($class['major_code'])) {
                $error = "Ngành đào tạo không hợp lệ!";
            } elseif ($this->classModel->create($class['class_code'], $class['class_name'], $class['major_code'])) {
                $this->redirectWithFlash('success', "Đã thêm lớp {$class['class_code']}.");
            } else {
                $error = "Thêm lớp thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/create.php';
    }
    public function edit($id) {
        $this->requireAdmin();
        $class = $this->classModel->findById($id);
        if (!$class) {
            $this->redirectWithFlash('danger', "Không tìm thấy lớp cần sửa!");
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_name'] = trim($_POST['class_name']);
            $class['major_code'] = trim($_POST['major_code']);
            if ($class['class_name'] === '' || $class['major_code'] === '') {
                $error = "Vui lòng nhập đầy đủ thông tin lớp!";
            } elseif (!$this->majorModel->findById($class['major_code'])) {
                $error = "Ngành đào tạo không hợp lệ!";
            } elseif ($this->classModel->update($class['class_code'], $class['class_name'], $class['major_code'])) {
                $this->redirectWithFlash('success', "Đã cập nhật lớp {$class['class_code']}.");
            } else {
                $error = "Cập nhật lớp thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/edit.php';
    }
    public function delete($id) {
        $this->requireAdmin();
        if (!$this->classModel->findById($id)) {
            $this->redirectWithFlash('danger', "Không tìm thấy lớp cần xóa!");
        }
        // Không cho xóa lớp còn sinh viên (CSDL đang để ON DELETE CASCADE sẽ xóa luôn sinh viên)
        $count = $this->classModel->countStudents($id);
        if ($count > 0) {
            $this->redirectWithFlash('warning', "Không thể xóa lớp $id vì còn $count sinh viên trong lớp.");
        }
        $this->classModel->delete($id);
        $this->redirectWithFlash('success', "Đã xóa lớp $id.");
    }
}
