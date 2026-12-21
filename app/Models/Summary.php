<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Summary extends Model
{
    protected $fillable = ['user_id', 'original_text', 'summary_text'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
