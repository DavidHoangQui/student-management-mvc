<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
class MajorController {
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->majorModel = new MajorModel(new DataBase());
    }
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }
    private function redirectWithFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header("Location: index.php?action=majors");
        exit();
    }
    // Danh sách + tìm kiếm ngành
    public function index() {
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $majors = $this->majorModel->all($keyword);
        require_once __DIR__ . '/../views/majors/index.php';
    }
    public function create() {
        $this->requireAdmin();
        $error = '';
        $major_code = '';
        $major_name = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_code = strtoupper(trim($_POST['major_code']));
            $major_name = trim($_POST['major_name']);
            if ($major_code === '' || $major_name === '') {
                $error = "Vui lòng nhập đầy đủ mã ngành và tên ngành!";
            } elseif (mb_strlen($major_code) > 5) {
                $error = "Mã ngành tối đa 5 ký tự!";
            } elseif ($this->majorModel->findById($major_code)) {
                $error = "Mã ngành này đã tồn tại!";
            } elseif ($this->majorModel->create($major_code, $major_name)) {
                $this->redirectWithFlash('success', "Đã thêm ngành $major_code.");
            } else {
                $error = "Thêm ngành thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/create.php';
    }
    public function edit($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) {
            $this->redirectWithFlash('danger', "Không tìm thấy ngành cần sửa!");
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major['major_name'] = trim($_POST['major_name']);
            if ($major['major_name'] === '') {
                $error = "Tên ngành không được để trống!";
            } elseif ($this->majorModel->update($major['major_code'], $major['major_name'])) {
                $this->redirectWithFlash('success', "Đã cập nhật ngành {$major['major_code']}.");
            } else {
                $error = "Cập nhật ngành thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/edit.php';
    }
    public function delete($id) {
        $this->requireAdmin();
        if (!$this->majorModel->findById($id)) {
            $this->redirectWithFlash('danger', "Không tìm thấy ngành cần xóa!");
        }
        // Không cho xóa ngành còn lớp (tránh xóa dây chuyền lớp và sinh viên)
        $count = $this->majorModel->countClasses($id);
        if ($count > 0) {
            $this->redirectWithFlash('warning', "Không thể xóa ngành $id vì còn $count lớp thuộc ngành này.");
        }
        $this->majorModel->delete($id);
        $this->redirectWithFlash('success', "Đã xóa ngành $id.");
    }
}
