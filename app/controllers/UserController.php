<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class UserController {
    private $userModel;
    private $roles = ['admin' => 'Quản trị viên', 'user' => 'Người dùng'];
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        // Toàn bộ chức năng quản lý người dùng chỉ dành cho admin
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $this->userModel = new UserModel(new DataBase());
    }
    private function redirectWithFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header("Location: index.php?action=users");
        exit();
    }
    // Kiểm tra dữ liệu mật khẩu; trả về chuỗi lỗi hoặc '' nếu hợp lệ
    private function validatePassword($password, $confirm) {
        if (mb_strlen($password) < 6) return "Mật khẩu phải có ít nhất 6 ký tự!";
        if ($password !== $confirm) return "Mật khẩu xác nhận không khớp!";
        return '';
    }
    // Danh sách + tìm kiếm người dùng
    public function index() {
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $role = isset($_GET['role']) && array_key_exists($_GET['role'], $this->roles) ? $_GET['role'] : '';
        $users = $this->userModel->all($keyword, $role);
        $roles = $this->roles;
        require_once __DIR__ . '/../views/users/index.php';
    }
    public function create() {
        $error = '';
        $user = ['username' => '', 'role' => 'user'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user['username'] = trim($_POST['username']);
            $user['role'] = $_POST['role'];
            $password = $_POST['password'];
            $confirm = $_POST['password_confirm'];
            if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $user['username'])) {
                $error = "Tên đăng nhập 3-50 ký tự, chỉ gồm chữ không dấu, số, dấu chấm và gạch dưới!";
            } elseif (!array_key_exists($user['role'], $this->roles)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($this->userModel->findByUsername($user['username'])) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } elseif (($error = $this->validatePassword($password, $confirm)) === '') {
                if ($this->userModel->create($user['username'], $password, $user['role'])) {
                    $this->redirectWithFlash('success', "Đã thêm người dùng {$user['username']}.");
                }
                $error = "Thêm người dùng thất bại!";
            }
        }
        $roles = $this->roles;
        require_once __DIR__ . '/../views/users/create.php';
    }
    public function edit($id) {
        $user = $this->userModel->findByUsername($id);
        if (!$user) {
            $this->redirectWithFlash('danger', "Không tìm thấy người dùng cần sửa!");
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newRole = $_POST['role'];
            $password = $_POST['password'];
            $confirm = $_POST['password_confirm'];
            if (!array_key_exists($newRole, $this->roles)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($user['role'] === 'admin' && $newRole !== 'admin' && $user['username'] === $_SESSION['user']['username']) {
                $error = "Bạn không thể tự hạ quyền admin của chính mình!";
            } elseif ($user['role'] === 'admin' && $newRole !== 'admin' && $this->userModel->countAdmins() <= 1) {
                $error = "Hệ thống phải còn ít nhất 1 admin!";
            } elseif ($password !== '' && ($error = $this->validatePassword($password, $confirm)) !== '') {
                // $error đã được gán thông báo lỗi mật khẩu
            } elseif ($this->userModel->update($user['username'], $newRole, $password)) {
                $this->redirectWithFlash('success', "Đã cập nhật người dùng {$user['username']}.");
            } else {
                $error = "Cập nhật người dùng thất bại!";
            }
            $user['role'] = $newRole;
        }
        $roles = $this->roles;
        require_once __DIR__ . '/../views/users/edit.php';
    }
    public function delete($id) {
        $user = $this->userModel->findByUsername($id);
        if (!$user) {
            $this->redirectWithFlash('danger', "Không tìm thấy người dùng cần xóa!");
        }
        if ($user['username'] === $_SESSION['user']['username']) {
            $this->redirectWithFlash('warning', "Bạn không thể tự xóa tài khoản đang đăng nhập!");
        }
        if ($user['role'] === 'admin' && $this->userModel->countAdmins() <= 1) {
            $this->redirectWithFlash('warning', "Không thể xóa admin cuối cùng của hệ thống!");
        }
        $this->userModel->delete($id);
        $this->redirectWithFlash('success', "Đã xóa người dùng $id.");
    }
}
