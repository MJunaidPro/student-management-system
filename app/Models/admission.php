<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class admission extends Model
{
    public function user(){
        return $this->belongsTo(user::class);

    }
    public function course(){
        return $this->belongsTo(course::class);

    }
}
