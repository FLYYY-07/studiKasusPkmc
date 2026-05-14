<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Field ini wajib ada agar data dari form bisa masuk ke database
    protected $fillable = ['nama_barang', 'jumlah', 'deskripsi'];
}