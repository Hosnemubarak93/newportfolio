<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_name',
        'description',
        'project_image',
        'stack',
        'is_active',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}