<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubUnit extends Model
{
    protected $fillable = ['unit_id', 'name', 'acronym'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }
}
