<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // PASTIKAN ADA KATA ELOQUENT DI SINI

class Book extends Model
{
    use HasFactory;

    // Ini biar kolomnya boleh diisi lewat Postman
    protected $fillable = ['judul', 'penulis', 'tahun'];
}
