<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'service_id',
        'category_name',
        'price',
    ];
    public function service()
    {
        return $this->belongsTo('App/Service', 'service_id');
    }
    protected $primaryKey = 'category_id';
}
