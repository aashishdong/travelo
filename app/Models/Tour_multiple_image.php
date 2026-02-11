<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour_multiple_image extends Model
{
    use HasFactory;

    use \Staudenmeir\EloquentJsonRelations\HasJsonRelationships;
    protected $fillable =['image_path'];

    public function tours()
    {
       return $this->hasManyJson(Tour::class, 'multiple_image_id');
    }
}
