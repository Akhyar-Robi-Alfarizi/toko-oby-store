<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cireng extends Model
{
    use HasFactory;

    protected $table = 'cireng';
    protected $primaryKey = 'id_cireng';

    protected $fillable = [
        'gambar',
        'harga',
        'rasa',
    ];
}
