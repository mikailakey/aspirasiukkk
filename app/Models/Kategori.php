<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'ket_kategori'
    ];

    public function aspirasi() {
        return $this->hasMany(Aspirasi::class, 'kategori_id');
    }
}
