<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\OrderModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        $userModel = new UserModel();
        $productModel = new ProductModel();
        $orderModel = new OrderModel();

        $data = [
            'totalUsers'    => $userModel->countAllResults(),
            'totalProducts' => $productModel->countAllResults(),
            'totalOrders'   => $orderModel->countAllResults(),
            'recentUsers'   => $userModel->orderBy('created_at','DESC')->limit(5)->find(),
        ];

        echo view('admin/layout', ['content' => '']);
    }

    public function logout()
    {
        // jika pakai session:
        session()->destroy();
        return redirect()->to('/login');
    }
}
