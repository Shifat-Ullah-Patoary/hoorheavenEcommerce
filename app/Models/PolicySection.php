<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PolicySection extends Model
{
    protected $fillable = [
        'policy_page_id',
        'title',
        'description',
        'sort_order',
    ];

    public function policyPage(): BelongsTo
    {
        return $this->belongsTo(PolicyPage::class);
    }
}
