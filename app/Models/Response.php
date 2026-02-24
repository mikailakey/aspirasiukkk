<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $table = 'response' ;
    protected $fillable = [
        'id_aspirasi' , 'users_id', 'message'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'users_id');
    }

    public function aspirasi(){
        return $this->belongsTo(Aspirasi::class, 'id_aspirasi');
    }
}
