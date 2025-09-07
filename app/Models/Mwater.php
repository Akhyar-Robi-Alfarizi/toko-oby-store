<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mwater extends Model
{
    use HasFactory;

    protected $table = 'mwater';
    protected $primaryKey = 'id_mwater';

    protected $fillable = [
        'gambar',
        'harga',
    ];
}
