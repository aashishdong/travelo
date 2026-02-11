<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable =['title','category_id','description','excerpt','slug','status','is_slider','image','meta_title','meta_keyword','meta_description','post_type','order_num','inner_image'];
   
 
}
