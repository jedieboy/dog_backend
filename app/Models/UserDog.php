<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Passport\HasApiTokens;

class UserDog extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'user_id',
        'breed',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
