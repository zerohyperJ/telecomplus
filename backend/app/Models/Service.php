<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = [
        'contract_id',
        'service_code',
        'plan_name',
        'price',
        'mbps',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($service) {
            if (empty($service->service_code)) {
                $service->service_code = self::generateUniqueServiceCode();
            }
        });
    }

    private static function generateUniqueServiceCode(): string
    {
        do {
            // Formato: SRV-YYYYMMDD-XXXX (ej: SRV-20251016-A3F9)
            $code = 'SRV-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 4));
        } while (self::where('service_code', $code)->exists());

        return $code;
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }
}
