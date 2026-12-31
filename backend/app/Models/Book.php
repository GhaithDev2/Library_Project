<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Book extends Model
{

    protected $fillable = [
        'name',
        'category_id',
        'author',
        'description',
        'quantity',
        'price',
        'image'
        ];

    protected $casts = [
        'name'=>'array',
        'author'=>'array',
        'description'=>'array'
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }



//لازم غير هالاسم ل orderitem
    public function overItems(){
        return $this->hasMany(OrderItem::class);
    }


    public function favorites(){
        return $this->hasMany(Favorite::class);
    }

}
