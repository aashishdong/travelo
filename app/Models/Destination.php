<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable =['title','description','slug','status','image','order_by','meta_title','meta_keyword','meta_description'];

    public function activities(){
        return $this->hasMany(Category::class);
    } 
    public function tours(){
        return $this->belongsTo(Tour::class,'categories_id');
    } 
}
