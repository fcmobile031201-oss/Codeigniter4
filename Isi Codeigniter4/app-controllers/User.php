<?php 

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CartModel;
use App\Models\OrderModel;
use CodeIgniter\Database\Config;

class User extends BaseController
{
    
    /*
    |--------------------------------------------------------------------------
    | CART COUNT (AJAX)
    |--------------------------------------------------------------------------
    */
    public function cartCount()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        $count = $db->table('cart_items')
                    ->where('user_id', $userId)
                    ->countAllResults();

        return $this->response->setJSON(['count' => $count]);
    }


    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD (FIXED WITH PAGINATION)
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $productModel = new ProductModel();
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        // FIX: Menggunakan paginate(6) dan orderBy DESC untuk menampilkan produk terbaru di depan
        $data['products']   = $productModel
            ->orderBy('created_at', 'DESC') 
            ->paginate(6);
            
        // PENTING: Mengambil objek pager untuk view
        $data['pager'] = $productModel->pager; 

        $data['user_name']  = session()->get('name') ?? 'User';
        $data['cart_count'] = $db->table('cart_items')->where('user_id', $userId)->countAllResults();

        echo view('user/layout', [
            'content'      => view('user/dashboard', $data),
            'content_data' => $data,
            'cart_count'   => $data['cart_count']
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | CART PAGE
    |--------------------------------------------------------------------------
    */
    public function cart()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        $items = $db->table('cart_items')
            ->select('cart_items.*, products.name AS product_name, products.price, products.image')
            ->join('products', 'products.id = cart_items.product_id')
            ->where('cart_items.user_id', $userId)
            ->get()
            ->getResultArray();

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));

        $data = [
            'items'     => $items,
            'total'     => $total,
            'user_name' => session()->get('name')
        ];

        echo view('user/layout', [
            'content'      => view('user/cart', $data),
            'content_data' => $data
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | ADD TO CART (FIXED: Menggunakan JSON Response untuk AJAX)
    |--------------------------------------------------------------------------
    */
    public function addToCart()
    {
        $db = \Config\Database::connect();
        $cartModel = new CartModel();
        $userId = session()->get('user_id');

        // Pastikan user sudah login (Cek tambahan jika belum ada filter)
        if (!$userId) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Harap login terlebih dahulu.']);
        }
        
        $productId = $this->request->getPost('product_id');
        $qty       = $this->request->getPost('qty') ?? 1;
        $size      = $this->request->getPost('size');
        
        // Basic validation
        if (!$productId || !$size) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Produk atau ukuran tidak valid.']);
        }


        $existing = $db->table('cart_items')
            ->where([
                'user_id'    => $userId,
                'product_id' => $productId,
                'size'       => $size
            ])
            ->get()
            ->getRowArray();

        if ($existing) {
            // Update quantity
            $cartModel->update($existing['id'], [
                'qty' => $existing['qty'] + $qty
            ]);
        } else {
            // Insert new item
            $cartModel->insert([
                'user_id'    => $userId,
                'product_id' => $productId,
                'qty'        => $qty,
                'size'       => $size
            ]);
        }

        // KUNCI PERBAIKAN: Mengembalikan JSON sukses, BUKAN redirect
        return $this->response->setJSON(['status' => 'success', 'message' => 'Berhasil ditambahkan ke keranjang.']);
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE CART ITEM
    |--------------------------------------------------------------------------
    */
    public function updateCart($id)
    {
        $cartModel = new CartModel();
        $qty = $this->request->getPost('qty');

        $cartModel->update($id, ['qty' => $qty]);

        return redirect()->to('/user/cart');
    }


    /*
    |--------------------------------------------------------------------------
    | REMOVE CART ITEM
    |--------------------------------------------------------------------------
    */
    public function removeCart($id)
    {
        $cartModel = new CartModel();
        $cartModel->delete($id);

        return redirect()->to('/user/cart');
    }


    /*
    |--------------------------------------------------------------------------
    | DIRECT BUY FORM (Memuat form untuk satu produk)
    |--------------------------------------------------------------------------
    */
    public function directBuy($productId)
    {
        $productModel = new ProductModel(); 
        
        $item = $productModel->find($productId);

        if (!$item) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        // FIX: Pastikan $qty selalu terdefinisi untuk View
        $size = $this->request->getGet('size');
        $qty = $this->request->getGet('qty') ?? 1; 

        if (!$size) {
            return redirect()->back()->with('error', 'Pilih ukuran sepatu terlebih dahulu.');
        }

        // Siapkan data untuk dikirim ke View
        $data = [
            'item'      => $item, 
            'size'      => $size,
            'qty'       => $qty, // FIX: Variabel $qty dikirim ke View
            'user_name' => session()->get('name')
        ];

        // Muat view
        echo view('user/layout', [
            'content'      => view('user/direct_buy_form', $data), 
            'content_data' => $data
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | PROCESS DIRECT BUY (Menyimpan data pembelian langsung)
    |--------------------------------------------------------------------------
    */
    public function processDirectBuy()
    {
        $db = Config::connect();

        $userId         = session()->get('user_id');
        $address        = $this->request->getPost('address');
        $payment_method = $this->request->getPost('payment_method');
        // PENAMBAHAN: Tangkap Nomor Telepon
        $phone_number   = $this->request->getPost('phone_number');
        
        // Data Khusus Beli Langsung
        $productId = $this->request->getPost('product_id');
        $qty = $this->request->getPost('qty');
        $size = $this->request->getPost('size');
        $price = $this->request->getPost('price'); 
        
        // Validasi
        if (!$address || !$payment_method || !$productId || !$qty || !$size || !$price || !$phone_number) {
            return redirect()->back()->with('error', 'Semua field wajib diisi.');
        }

        $total = $price * $qty; 

        // 1. Insert Order
        $db->table('orders')->insert([
            'user_id'        => $userId,
            'total'          => $total,
            'status'         => 'pending',
            'address'        => $address,
            // SIMPAN NOMOR TELEPON
            'phone_number'   => $phone_number, 
            'payment_method' => $payment_method,
            'created_at'     => date('Y-m-d H:i:s')
        ]);

        $orderId = $db->insertID();

        // 2. Insert Order Item (Hanya 1 item)
        $db->table('order_items')->insert([
            'order_id' => $orderId,
            'product_id' => $productId,
            'qty' => $qty,
            'size' => $size,
            'price' => $price
        ]);

        // 3. Redirect ke halaman order detail
        return redirect()->to('/user/order/' . $orderId)
            ->with('success', 'Order pembelian langsung dibuat. Silakan upload bukti pembayaran.');
    }


    /*
    |--------------------------------------------------------------------------
    | CHECKOUT FORM (dari Keranjang)
    |--------------------------------------------------------------------------
    */
    public function checkoutForm()
    {
        $db = Config::connect();
        $userId = session()->get('user_id');

        $items = $db->table('cart_items')
            ->select('cart_items.*, products.name AS product_name, products.price, products.image')
            ->join('products', 'products.id = cart_items.product_id')
            ->where('cart_items.user_id', $userId)
            ->get()
            ->getResultArray();

        if (empty($items)) {
            return redirect()->to('/user/cart')->with('error', 'Keranjang kosong.');
        }

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));

        $data = [
            'items'     => $items,
            'total'     => $total,
            'user_name' => session()->get('name')
        ];

        echo view('user/layout', [
            'content'      => view('user/checkout_form', $data),
            'content_data' => $data
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | PROCESS CHECKOUT (FIXED: Menambahkan logic phone_number)
    |--------------------------------------------------------------------------
    */
    public function processCheckout()
    {
        $db = Config::connect();
        $cartModel = new CartModel();

        $userId         = session()->get('user_id');
        $address        = $this->request->getPost('address');
        $payment_method = $this->request->getPost('payment_method');
        // PENAMBAHAN: Tangkap Nomor Telepon
        $phone_number   = $this->request->getPost('phone_number');

        // Validasi
        if (!$address || !$payment_method || !$phone_number) {
            return redirect()->back()->with('error', 'Isi alamat, nomor telepon, & metode bayar.');
        }

        $items = $db->table('cart_items')
            ->select('cart_items.*, products.price')
            ->join('products', 'products.id = cart_items.product_id')
            ->where('cart_items.user_id', $userId)
            ->get()
            ->getResultArray();

        if (empty($items)) {
            return redirect()->to('/user/cart')->with('error', 'Keranjang kosong.');
        }

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));

        // 1. Insert Order
        $db->table('orders')->insert([
            'user_id'        => $userId,
            'total'          => $total,
            'status'         => 'pending',
            'address'        => $address,
            // SIMPAN NOMOR TELEPON
            'phone_number'   => $phone_number,
            'payment_method' => $payment_method,
            'created_at'     => date('Y-m-d H:i:s')
        ]);

        $orderId = $db->insertID();

        // 2. Insert Order Items
        foreach ($items as $it) {
            $db->table('order_items')->insert([
                'order_id'   => $orderId,
                'product_id' => $it['product_id'],
                'qty'        => $it['qty'],
                'size'       => $it['size'],
                'price'      => $it['price']
            ]);
        }

        // 3. Hapus keranjang
        $cartModel->where('user_id', $userId)->delete();

        return redirect()->to('/user/order/' . $orderId)
            ->with('success', 'Order dibuat. Silakan upload bukti pembayaran.');
    }


    /*
    |--------------------------------------------------------------------------
    | LIST ORDERS
    |--------------------------------------------------------------------------
    */
    public function orders()
    {
        $db = Config::connect();
        $userId = session()->get('user_id');

        $orders = $db->table('orders')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($orders as &$o) {
            $o['items'] = $db->table('order_items')
                ->select('order_items.*, products.name AS product_name')
                ->join('products', 'products.id = order_items.product_id')
                ->where('order_items.order_id', $o['id'])
                ->get()
                ->getResultArray();
        }

        $data = [
            'orders'    => $orders,
            'user_name' => session()->get('name')
        ];

        echo view('user/layout', [
            'content'      => view('user/orders', $data),
            'content_data' => $data
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | ORDER DETAIL
    |--------------------------------------------------------------------------
    */
    public function orderDetail($id)
    {
        $db = Config::connect();
        $userId = session()->get('user_id');

        $order = $db->table('orders')
            ->where(['id' => $id, 'user_id' => $userId])
            ->get()
            ->getRowArray();

        if (!$order) {
            return redirect()->to('/user/orders')->with('error', 'Order tidak ditemukan.');
        }

        $items = $db->table('order_items')
            ->select('order_items.*, products.name AS product_name, products.image')
            ->join('products', 'products.id = order_items.product_id')
            ->where('order_items.order_id', $id)
            ->get()
            ->getResultArray();

        $data = [
            'order'     => $order,
            'items'     => $items,
            'user_name' => session()->get('name')
        ];

        echo view('user/layout', [
            'content'      => view('user/order_detail', $data),
            'content_data' => $data
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | UPLOAD PAYMENT PROOF (FINAL FIX)
    |--------------------------------------------------------------------------
    */
    public function uploadProof($orderId)
    {
        $db = Config::connect();
        $userId = session()->get('user_id');

        $order = $db->table('orders')
            ->where(['id' => $orderId, 'user_id' => $userId])
            ->get()
            ->getRowArray();

        if (!$order) {
            return redirect()->to('/user/orders')->with('error', 'Order tidak ditemukan.');
        }

        $file = $this->request->getFile('payment_proof');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Unggah bukti pembayaran.');
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file->getClientMimeType(), $allowed)) {
            return redirect()->back()->with('error', 'Format tidak didukung.');
        }

        // simpan ke public/uploads/payments/
        $savePath = FCPATH . 'uploads/payments/';

        if (!is_dir($savePath)) {
            mkdir($savePath, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($savePath, $newName);

        // HAPUS updated_at (penyebab error!)
        $db->table('orders')
            ->where('id', $orderId)
            ->update([
                'payment_proof' => 'uploads/payments/' . $newName,
                'status'        => 'waiting_confirmation'
            ]);

        return redirect()->to('/user/orders')
            ->with('success', 'Bukti pembayaran dikirim. Menunggu verifikasi admin.');
    }

}