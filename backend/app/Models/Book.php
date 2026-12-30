<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Book extends Model
{

    protected $fillable = [
        'name',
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
        'author'=>'author',
        'description'=>'array'
    ];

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
