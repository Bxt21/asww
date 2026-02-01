<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Repair extends Model
{
    protected $fillable = [
        'user_id',
        'unit_id',
        'sub_unit_id',
        'complaint',
        'complaint_date_time',
        'specs',
        'diagnosis',
        'diagnosis_status',
        'recommendations',
        'date_release',
        'office_concern',
        'received_by',
        'photo_path',
        'items_received',
        'repair_type',
    ];

    protected $casts = [
        'complaint_date_time' => 'datetime',
        'date_release' => 'date',
    ];



    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function subUnit(): BelongsTo
    {
        return $this->belongsTo(SubUnit::class);
    }
}
