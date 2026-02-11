<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teamcategory extends Model
{
    use HasFactory;

   protected $fillable =['name','description','slug','status'];

   public function teams(){
       return $this->hasMany(Team::class,'teamCategory_id')->orderBy('order_by','asc');
   }
}
