<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Database\Config;

class Konfirmasi extends BaseController
{
    public function index()
    {
        $db = Config::connect();

        // Ambil semua order + nama user (Tidak ada kondisi WHERE, sehingga semua status masuk)
        $orders = $db->table('orders')
            ->select('orders.*, users.name as user_name')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.created_at', 'DESC')
            ->get()
            ->getResultArray();

        // Ambil detail item untuk setiap order
        foreach ($orders as &$o) {
            $o['items'] = $db->table('order_items')
                ->select('order_items.qty, order_items.size, products.name AS product_name')
                ->join('products', 'products.id = order_items.product_id')
                ->where('order_items.order_id', $o['id'])
                ->get()
                ->getResultArray();
        }

        // Siapkan data untuk View
        $data = [
            'orders' => $orders
        ];

        // Muat view
        return view('admin/layout', [
            'content' => view('admin/konfirmasi/index', $data) // Menggunakan $data langsung
        ]);
    }


    public function confirm($orderId)
    {
        // ... (method confirm tetap sama)
        $db = Config::connect();

        // Ambil order
        $order = $db->table('orders')->where('id', $orderId)->get()->getRowArray();
        if (!$order) {
            return redirect()->back()->with('error', 'Order tidak ditemukan.');
        }

        if (empty($order['payment_proof'])) {
            return redirect()->back()->with('error', 'Bukti pembayaran belum diupload.');
        }

        if (!in_array($order['status'], ['pending', 'waiting_confirmation'])) {
            return redirect()->back()->with('error', 'Order sudah diproses.');
        }

        // Ambil item dari tabel YANG BENAR: order_items
        $items = $db->table('order_items')
            ->where('order_id', $orderId)
            ->get()
            ->getResultArray();

        // Kurangi stok
        foreach ($items as $it) {
            $db->table('products')
                ->where('id', $it['product_id'])
                ->set('stock', 'stock - ' . (int)$it['qty'], false)
                ->update();
        }

        // Update status
        $db->table('orders')
            ->where('id', $orderId)
            ->update([
                'status' => 'paid'
            ]);

        return redirect()->to('/admin/konfirmasi')->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }


    public function reject($orderId)
    {
        // ... (method reject tetap sama)
        $db = Config::connect();

        $order = $db->table('orders')->where('id', $orderId)->get()->getRowArray();
        if (!$order) {
            return redirect()->back()->with('error', 'Order tidak ditemukan.');
        }

        if (!in_array($order['status'], ['pending', 'waiting_confirmation'])) {
            return redirect()->back()->with('error', 'Order sudah diproses.');
        }

        $db->table('orders')
            ->where('id', $orderId)
            ->update([
                'status' => 'rejected'
            ]);

        return redirect()->to('/admin/konfirmasi')->with('error', 'Pembayaran ditolak.');
    }
}