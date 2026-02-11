<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripReview extends Model
{
    use HasFactory;

   protected $fillable =['tour_id','name','email','address','title','detail','trip_rating','meal_rating','guide_rating','transportation_rating','money_rating','accommodation_rating','verified'];

   public function tour(){
   	return $this->belongsTo(Tour::class);
   }
}
