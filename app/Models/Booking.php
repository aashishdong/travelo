<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
     protected $primaryKey = 'id';

    protected $fillable =['departure_id','departureprice','departuredate','tour_id','name','middle_name','last_name','dateofbirth','email','phone','travellingdate','gender','country','passnumber','no_of_people','instructions'];

    public function tour(){
    	return $this->belongsTo(Tour::class);
    }
}
