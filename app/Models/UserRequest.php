<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'category_id',
    ];

    public function userr()
    {
        return $this->belongsTo(Userr::class, 'id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    protected $primaryKey = 'request_id';

}