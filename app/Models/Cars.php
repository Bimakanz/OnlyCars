<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cars extends Model
{
    protected $fillable = [
        "nama_cars",
        "harga_cars",
        "km_cars",
        "tahun_cars",
        "gambar_cars"
    ];
}
