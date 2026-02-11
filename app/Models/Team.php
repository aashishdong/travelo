<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

   protected $fillable =['name','image','language','experience','designation','content','slug','status','teamCategory_id','summery','is_expert','order_by','location'];
}
