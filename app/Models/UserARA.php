<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserARA extends Model
{
    use HasFactory;

    protected $table = 'user_aras';

    protected $fillable = [
        'name', 'username', 'role', 'active', 'email', 'password',
    ];

    // Relación 1:N (Un usuario tiene muchos posts)
    public function posts()
    {
        return $this->hasMany(PostARA::class, 'user_id');
    }
}
