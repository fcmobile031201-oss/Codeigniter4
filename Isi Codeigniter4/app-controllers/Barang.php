<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Barang extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $data['products'] = $model->orderBy('created_at','DESC')->findAll();

        echo view('admin/layout', ['content' => view('admin/barang/index', $data)]);
    }

    public function save()
    {
        $model = new ProductModel();

        $img = $this->request->getFile('image');
        $imageName = null;
        if ($img && $img->isValid()) {
            $imageName = $img->getRandomName();
            
            // PERBAIKAN DI SINI:
            // Menggunakan FCPATH agar file masuk ke public_html/uploads
            $img->move(FCPATH . 'uploads', $imageName);
        }

        $model->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
            'image' => $imageName,
            'sizes' => $this->request->getPost('sizes'),
        ]);

        return redirect()->to('/admin/barang')->with('success', 'Produk berhasil ditambahkan');
    }

    public function update($id)
    {
        $model = new ProductModel();
        $img = $this->request->getFile('image');
        $imageName = $this->request->getPost('old_image');

        if ($img && $img->isValid()) {
            $imageName = $img->getRandomName();
            
            // PERBAIKAN DI SINI:
            // Ubah tujuan upload ke folder uploads yang sejajar index.php
            $img->move(FCPATH . 'uploads', $imageName);

            // Opsional: Hapus gambar lama jika ada gambar baru (agar server tidak penuh)
            $oldImage = $this->request->getPost('old_image');
            if ($oldImage && file_exists(FCPATH . 'uploads/' . $oldImage)) {
                 @unlink(FCPATH . 'uploads/' . $oldImage);
            }
        }

        $model->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
            'image' => $imageName,
            'sizes' => $this->request->getPost('sizes'),
        ]);

        return redirect()->to('/admin/barang')->with('success', 'Produk berhasil diupdate');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $item = $model->find($id);
        
        // PERBAIKAN DI SINI:
        // Pastikan menghapus file dari lokasi yang benar
        if ($item && $item['image']) {
            $file = FCPATH . 'uploads/' . $item['image'];
            if (file_exists($file)) @unlink($file);
        }
        
        $model->delete($id);
        return redirect()->to('/admin/barang')->with('success', 'Produk berhasil dihapus');
    }
    // --- TAMBAHAN BARU UNTUK HALAMAN DETAIL & CEK LOGIN ---
    public function detail($id)
    {
        // 1. LOGIKA CEK LOGIN
        // Kita cek session. Sesuaikan 'logged_in' dengan nama session di Auth Anda.
        // Jika belum login, tendang ke halaman /login
        if (! session()->get('logged_in')) { 
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk melihat detail produk.');
        }

        // 2. JIKA SUDAH LOGIN, AMBIL DATA PRODUK
        $model = new ProductModel();
        $data['product'] = $model->find($id);

        // Cek apakah produknya ada?
        if (empty($data['product'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan: ' . $id);
        }

        // 3. TAMPILKAN VIEW DETAIL
        // Pastikan Anda sudah punya file view: app/Views/detail_produk.php
        // Jika belum punya, buat file baru di folder Views dengan nama detail_produk.php
        return view('detail', $data);
    }
}