<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'stripe_price_id',
        'max_tools',
        'max_categories',
        'max_members',
    ];

    public function workspaces()
    {
        return $this->hasMany(Workspace::class);
    }
}

