<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;
    protected $table = "enquiry";

    protected $fillable =['tour_id','name','email','phone','tourtype','date','adult_num','child_num','question'];

   public function tour(){
   	return $this->belongsTo(Tour::class);
   }
}
