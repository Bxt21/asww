<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class Repair extends Model
{
    protected $fillable = [
        'user_id',
        'complaint',
        'complaint_date_time',
        'specs',
        'delivery_method',
        'diagnosis',
        'diagnosis_status',
        'recommendations',
        'date_release',
        'office_concern',
        'received_by',
        'photo_path',
        'shipping_receipt_path',
        'items_received',
    ];

    protected $casts = [
        'complaint_date_time' => 'datetime',
        'date_release' => 'date',
    ];

    /**
     * Get the decrypted shipping receipt path
     */
    public function getShippingReceiptPathAttribute($value)
    {
        if (!$value) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            // If decryption fails, return null
            return null;
        }
    }

    /**
     * Set the encrypted shipping receipt path
     */
    public function setShippingReceiptPathAttribute($value)
    {
        if ($value === null || $value === '') {
            $this->attributes['shipping_receipt_path'] = null;
        } else {
            $this->attributes['shipping_receipt_path'] = Crypt::encryptString($value);
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
