<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class CartController extends BaseController
{
    /*
    |--------------------------------------------------------------------------
    | ADD TO CART (FINAL)
    |--------------------------------------------------------------------------
    */
    public function add()
    {
        if (!session()->get('logged_in')) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu',
                    'redirect' => site_url('login')
                ]);
            }
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $userId     = session()->get('user_id');
        $productId  = $this->request->getPost('product_id');
        $size       = $this->request->getPost('size');
        $qty        = max(1, (int)$this->request->getPost('qty'));

        $cm = new CartModel();

        // check apakah item sudah ada di cart
        $existing = $cm->where('user_id', $userId)
                       ->where('product_id', $productId)
                       ->where('size', $size)
                       ->first();

        if ($existing) {
            // update qty
            $cm->update($existing['id'], [
                'qty' => $existing['qty'] + $qty
            ]);
        } else {
            // tambah item baru
            $cm->save([
                'user_id'    => $userId,
                'product_id' => $productId,
                'size'       => $size,
                'qty'        => $qty
            ]);
        }

        // hitung total item di cart
        $items = $cm->where('user_id', $userId)->findAll();

        $pm = new ProductModel();
        foreach ($items as &$it) {
            $it['product'] = $pm->find($it['product_id']);
        }

        $count = 0;
        foreach ($items as $it) {
            $count += (int)$it['qty'];
        }

        $miniHtml = view('cart/mini', ['items' => $items]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'count'   => $count,
                'miniHtml'=> $miniHtml,
                'token'   => csrf_hash(),
                'message' => 'Produk berhasil ditambahkan ke keranjang'
            ]);
        }

        return redirect()->to('/cart')->with('success', 'Produk berhasil ditambahkan');
    }


    /*
    |--------------------------------------------------------------------------
    | VIEW CART
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');

        $cm = new CartModel();
        $items = $cm->where('user_id', $userId)->findAll();

        $pm = new ProductModel();
        foreach ($items as &$it) {
            $it['product'] = $pm->find($it['product_id']);
        }

        return view('cart/index', ['items' => $items]);
    }


    /*
    |--------------------------------------------------------------------------
    | BUY NOW (langsung masuk cart, tidak checkout)
    |--------------------------------------------------------------------------
    */
    public function buyNow($productId)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $cm = new CartModel();

        $existing = $cm->where('user_id', $userId)
                       ->where('product_id', $productId)
                       ->first();

        if ($existing) {
            $cm->update($existing['id'], ['qty' => $existing['qty'] + 1]);
        } else {
            $cm->save([
                'user_id'    => $userId,
                'product_id' => $productId,
                'qty'        => 1
            ]);
        }

        return redirect()->to('/cart')->with('success', 'Produk ditambahkan ke keranjang');
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE CART ITEM
    |--------------------------------------------------------------------------
    */
    public function delete($id)
    {
        $cm = new CartModel();
        $cm->delete($id);

        return redirect()->to('/cart')->with('success', 'Item berhasil dihapus.');
    }
}
