<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Biar nim, nama, jurusan bisa diisi dari Postman
    protected $fillable = ['nim', 'nama', 'jurusan'];
}
