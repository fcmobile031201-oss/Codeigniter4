<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel; // Pastikan model user dimuat

class Akun extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        // Mengambil semua user (termasuk admin, jika Anda ingin menyaring, tambahkan ->where('role', 'user'))
        $data['users'] = $model->orderBy('created_at','DESC')->findAll();

        return view('admin/layout', ['content' => view('admin/akun/index', $data)]);
    }

    // Method untuk menampilkan form tambah akun
    public function add()
    {
        return view('admin/layout', [
            'content' => view('admin/akun/add') // View baru untuk form tambah
        ]);
    }

    // Method untuk memproses penambahan akun baru oleh Admin
    public function save()
    {
        $m = new UserModel();
        
        $data = [
            'name'         => $this->request->getPost('name'),
            'email'        => $this->request->getPost('email'),
            'password'     => $this->request->getPost('password'),
            'phone_number' => $this->request->getPost('phone_number'), // Field baru
            'role'         => $this->request->getPost('role') ?? 'user' // Admin bisa set role
        ];
        
        // Cek validasi sederhana (Anda mungkin perlu validasi yang lebih kompleks)
        if ($m->insert($data)) {
            return redirect()->to('/admin/akun')->with('success', 'Akun baru berhasil ditambahkan.');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan akun. Cek error validasi atau data.');
        }
    }

    // Method untuk menghapus akun user
    public function delete($id)
    {
        $m = new UserModel();
        
        // Mencegah Admin menghapus akunnya sendiri (Opsional tapi disarankan)
        if ($id == session()->get('user_id')) {
            return redirect()->to('/admin/akun')->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        $m->delete($id);

        return redirect()->to('/admin/akun')->with('success', 'Akun user berhasil dihapus.');
    }
}