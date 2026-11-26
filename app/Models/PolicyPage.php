<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PolicyPage extends Model
{
    protected $fillable = [
        'type',
        'title',
        'introduction',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(PolicySection::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
