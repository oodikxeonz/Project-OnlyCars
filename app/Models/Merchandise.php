<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchandise extends Model
{
    use HasFactory;

    // Masukkan field yang boleh diisi massal di sini
 protected $fillable = [
    'name',
    'price',
    'description',
    'image',
];

    // Jika ada field yang perlu di-cast, bisa ditambahkan di sini
    protected $casts = [
        'price' => 'integer',
    ];
}
