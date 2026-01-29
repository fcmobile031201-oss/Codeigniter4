<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    // FIX: Menambahkan 'phone_number' agar data bisa disimpan saat insert/update
    protected $allowedFields = ['name','email','password','role','created_at', 'phone_number']; 
}