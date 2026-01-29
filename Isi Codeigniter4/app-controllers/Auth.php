<?php
namespace App\Controllers;
use App\Models\UserModel;
use CodeIgniter\Controller; // Pastikan menggunakan use CodeIgniter\Controller atau extend BaseController

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        // ... (Logika attemptLogin tetap sama)
        $m = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $m->where('email', $email)->first();

        // validasi login
        if (!$user || $password !== $user['password']) {
            return redirect()->back()->with('error','Email atau password salah');
        }

        // SESSION FINAL
        session()->set([
            'id'        => $user['id'],
            'user_id'   => $user['id'],
            'name'      => $user['name'],
            'role'      => $user['role'],
            'logged_in' => true
        ]);

        // FIX REDIRECTION: Mengarahkan Admin ke Panel Barang
        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/barang');
        }

        // Redirection untuk user biasa
        return redirect()->to('/user/dashboard');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        // 1. DEKLARASI RULES VALIDASI BARU
        $rules = [
            'name'         => 'required',
            'email'        => 'required|valid_email|is_unique[users.email]', // Email harus valid dan unik
            'password'     => 'required|min_length[5]',
            'phone_number' => 'required' // FIX UTAMA: Nomor HP wajib diisi
        ];

        // 2. JALANKAN VALIDASI
        if (!$this->validate($rules)) {
            // Jika validasi GAGAL, kembalikan ke form dengan input sebelumnya dan error
            return redirect()->back()->withInput()->with('error', 'Semua kolom wajib diisi dan email harus unik.');
            
            // CATATAN: Untuk menampilkan error per field, Anda perlu menangani $validation error di view auth/register.php
        }

        // 3. DATA BERSIH: Lakukan insert
        $m = new UserModel();
        $data = [
            'name'         => $this->request->getPost('name'),
            'email'        => $this->request->getPost('email'),
            'password'     => $this->request->getPost('password'),
            'phone_number' => $this->request->getPost('phone_number'), 
            'role'         => 'user'
        ];

        // Lakukan insert data
        if ($m->insert($data)) {
            return redirect()->to('/login')->with('success','Registrasi berhasil, silakan login.');
        } else {
             // Jika gagal insert (misal, DB error lain)
             return redirect()->back()->withInput()->with('error','Gagal registrasi. Coba lagi nanti.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}