<?php
namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';

    // Semua field yang dipakai sistem harus diizinkan
    protected $allowedFields = [
        'user_id',
        'total',
        'status',
        'address',
        'payment_method',
        'payment_proof',
        'created_at',
        'updated_at'
    ];

    public function getOrdersWithDetails()
    {
        return $this->select('orders.*, users.name as user_name')
                    ->join('users', 'users.id = orders.user_id')
                    ->orderBy('orders.created_at', 'DESC')
                    ->findAll();
    }

    public function getOrderItems($orderId)
    {
        return $this->db->table('order_items') // FIX: bukan orders_items
            ->select('order_items.*, products.name as product_name')
            ->join('products', 'products.id = order_items.product_id')
            ->where('order_items.order_id', $orderId)
            ->get()->getResultArray();
    }
}
