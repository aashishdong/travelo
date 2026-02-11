<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fixeddeparture extends Model
{
    use HasFactory;
     protected $primaryKey = 'id';

    protected $fillable =['tour_id','date_range','quota','price'];

    public function tour(){
    	return $this->belongsTo(Tour::class);
    }
}
