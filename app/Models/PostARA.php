<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostARA extends Model
{
    use HasFactory;

    protected $table = 'post_aras';

    protected $fillable = [
        'user_id', 'title', 'content', 'excerpt', 'views', 
        'category', 'published_at', 'is_published'
    ];

    // Relación inversa (Un post pertenece a un usuario)
    public function user()
    {
        return $this->belongsTo(UserARA::class, 'user_id');
    }
}
