<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class ProductAdmin extends BaseController
{
    protected $productModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $data['products'] = $this->productModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/products/index', $data);
    }

    public function create()
    {
        return view('admin/products/create');
    }

    public function store()
    {
        // Validasi
        if (! $this->validate([
            'name' => 'required|min_length[3]',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'sizes' => 'required',
            'image' => 'max_size[image,4096]|is_image[image]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');
        $fileName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $fileName);
        }

        $this->productModel->save([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => (int)$this->request->getPost('price'),
            'stock' => (int)$this->request->getPost('stock'),
            'sizes' => $this->request->getPost('sizes'),
            'image' => $fileName
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id = null)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk tidak ditemukan: $id");
        }
        return view('admin/products/edit', ['product' => $product]);
    }

    public function update($id = null)
    {
        if (! $this->validate([
            'name' => 'required|min_length[3]',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'sizes' => 'required',
            'image' => 'max_size[image,4096]|is_image[image]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dataUpdate = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => (int)$this->request->getPost('price'),
            'stock' => (int)$this->request->getPost('stock'),
            'sizes' => $this->request->getPost('sizes'),
        ];

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $fileName);
            $dataUpdate['image'] = $fileName;
        }

        $this->productModel->update($id, $dataUpdate);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diupdate');
    }

    public function delete($id = null)
    {
        $product = $this->productModel->find($id);
        if ($product && $product['image']) {
            // optional: hapus file lama dari disk jika ingin
            @unlink(ROOTPATH . 'public/uploads/' . $product['image']);
        }

        $this->productModel->delete($id);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus');
    }
}
