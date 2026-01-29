<?php 
namespace App\Controllers;

use App\Models\ProductModel; // Pastikan Model dimuat
use CodeIgniter\Controller;

class Home extends Controller
{
    public function index()
    {
        $productModel = new ProductModel();

        // Menggunakan paginate() untuk 6 item per halaman
        // DAN mengurutkan berdasarkan created_at DESC (Terbaru Dulu)
        $data['products'] = $productModel
            ->orderBy('created_at', 'DESC') 
            ->paginate(6); 
            
        // Mengambil objek pager untuk view
        $data['pager'] = $productModel->pager; 

        return view('home', $data);
    }
    public function cekSesi()
{
    $session = session();
    echo "<h3>Isi Session Saat Ini:</h3>";
    echo '<pre>';
    print_r($session->get());
    echo '</pre>';
    
    echo "<hr>";
    echo "User ID: " . $session->get('user_id') . "<br>";
    echo "Role: " . $session->get('role') . "<br>";
}
}