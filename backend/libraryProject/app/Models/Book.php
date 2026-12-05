<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Book extends Model
{
    public function category(){
        return $this->belongsTo(Category::class);
    }




    public function overItems(){
        return $this->hasMany(OrderItem::class);
    }


    public function favorites(){
        return $this->hasMany(Favorite::class);
    }

}
