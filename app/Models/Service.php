<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $fillable=[
        'service_type', 
        'service_description'
    ];
    protected $primaryKey = 'service_id';

    
    public function Category()
    {
        return $this->hasMany('App/Category', 'service_id');
    }

}