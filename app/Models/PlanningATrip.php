<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanningATrip extends Model
{
    use HasFactory;

   protected $fillable =['first_name','last_name','contact','email','address','how_you_travelling','arrival_date','destination','trip','accommodation','budget_range','queries','budgettype','arrivaldatetype','information_giver','departure-date','approximate-date','currentphase','lookingfor'];

   public function destination(){
   	return $this->belongsTo(Destination::class);
   }

   public function tour(){
       return $this->belongsTo(Tour::class,'trip','id');
   }
}
