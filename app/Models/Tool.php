<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'category_id',
        'name',
        'slug',
        'description',
        'tool_type',
        'meta_title',
        'meta_description',
        'is_active',
        'popular_score',
        'uses_count',
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
