<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightMenuu extends Model
{
    use HasFactory;
    protected $table='flight_menuus';
    protected $fillable = ['name',
    'url',
    'parent_id',
    'order_id',
    'is_active'];
}
