<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'title',
        'short_description',
        'long_description',
        'blog_image',
        'is_active',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}