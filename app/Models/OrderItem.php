<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public function book(){
        return $this->belongsTo(Book::class);
    }



    public function orders(){
        return $this->belongsTo(Order::class);
    }





}
