<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable =['title','description','destination_id','excerpt','slug','status','image','category_icon','meta_title','meta_keyword','meta_description','show_infront','trekkinginNepal','order_num','parent_id'];

    public function tour(){
    	return $this->hasMany(Tour::class,'categories_id','id');
    }

    public function childCategories(){
        return $this->hasMany(Category::class,'parent_id','id');
    }
    public function destination(){
        return $this->belongsTo(Destination::class);
    }

    
}
