<?php
class AdminController extends Controller {
    public function __construct() {
        $this->requireRole('admin');
    }

    public function daftarUser() {
        $userModel = $this->model('User');
        $data = [
            'title' => 'Daftar User',
            'data' => $userModel->getAll()
        ];
        $this->view('dashboard/admin/daftarUser', $data);
    }
    
    public function tambahArea() {
        $this->view('dashboard/admin/area/tambahArea');
    }
    
    public function tambahUser() {
        $userModel = $this->model('User');
        $data = [
            'title' => 'Tambah User'
            ];
        $this->view('dashboard/admin/user/tambahUser', $data);
    }
}