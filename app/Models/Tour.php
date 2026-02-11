<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;
    use \Staudenmeir\EloquentJsonRelations\HasJsonRelationships;
     protected $primaryKey = 'id';

    protected $fillable =['title','destinations_id',
    'categories_id','over_view','image','map_image',
    'itineray','itineray_description','includes',
    'excludes','terms_conditions','equipments','faq',
    'faq_description','slug','status','multiple_image_id',
    'meta_title','meta_keyword','meta_description','day_meta',
    'useful_information','days','regular_price','offer_price',
    'ratings','address','highlights','shortcuts','start_at','end_at',
    'transport','duration','trip_grade','max_altitude',
    'accomodation','no_reviews','video','map_url','is_slider'];

    protected $casts = [
       'multiple_image_id' => 'json',
    ];

    public function multiple_images(){
    	return $this->belongsToJson(Tour_multiple_image::class, 'multiple_image_id');
    }

    public function destination($id){
    	$tour = $this->find($id);
        $destination_id = json_decode($tour->destinations_id);
        return Destination::where('id',$destination_id[0])->first()->title ?? '';
       
    }

    public function destination_search(){
        return $this->hasMany(Destination::class,'id','destinations_id');
    }

    
    public function review(){
        return $this->hasMany(Review::class);
    }

    // function reviews() {

    //     return $this->hasMany('Review');
    // }
}
