<?php

require_once 'core/Controller.php';
require_once 'app/models/User.php';

class UserController extends Controller {
    private $userModel;
    public function __construct() {
        $this->userModel = new User();
    }

    public function index() {
        $userModel = new User();
        $users = $userModel->getAll();

        $this->view('user/index', [
            'users' => $users
        ]);
    }

    public function store() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?url=admin/tambahUser');
        }

        // ambil input
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? '';

        $errors = [];

        // ===== VALIDASI =====
        if ($nama === '') {
            $errors[] = 'Nama wajib diisi';
        }

        if ($username === '') {
            $errors[] = 'Username wajib diisi';
        }

        if (strlen($username) < 6) {
            $errors[] = 'Username minimal 6 karakter';
        }

        if (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
            $errors['nama'] = 'Nama hanya boleh huruf';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter';
        }

        if ($role === '') {
            $errors[] = 'Role wajib diisi';
        }

        if ($password !== $confirm) {
            $errors[] = "Konfirmasi password tidak cocok";

        }

        $userModel = $this->model('User');

        if ($username && $userModel->usernameExists($username)) {
            $errors['username'] = 'Username sudah digunakan';
        }

        // ===== JIKA ADA ERROR =====
        if (!empty($errors)) {
            $this->view('dashboard/admin/user/tambahUser', ['errors' => implode('<br>', $errors)]);
            return;
        }

        // ===== SIMPAN =====
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $userId = $userModel->insertUser([
            'nama' => $nama,
            'username' => $username,
            'password' => $hash,
            'role' => $role
        ]);

        if (!$userId) {
            $this->view('dashboard/admin/user/tambahUser', ['errors' => 'Gagal menyimpan user'
            ]);
            return;
        }
        if ($userId) {
            $data = [
                'title' => 'Daftar User',
                'data' => $userModel->getAll(),
                'success' => 'Berhasil menyimpan user',
            ];
            $this->view('dashboard/admin/daftarUser', $data);
            return;
        }
    }
}