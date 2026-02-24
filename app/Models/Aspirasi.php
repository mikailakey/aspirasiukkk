<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $table = 'aspirasi';
    //menentukan kolom yang bisa diisi (mass assigment)
    protected $fillable = [
        'user_id', 'title', 'description', 'photo', 'status', 'id_kategori'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori(){
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function response(){
        return $this->hasMany(Response::class, 'id_aspirasi');
    }
}
