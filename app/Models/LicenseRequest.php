<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LicenseRequest extends Model
{
    protected $fillable = [
        'store_name',
        'customer_name',
        'customer_phone',
        'machine_id',
        'transfer_number',
        'plan_type',
        'plan_label',
        'status',
        'reg_date',
        'expiry_date',
        'activation_key',
    ];

    public static function generateActivationKey(string $machineId, string $expiryDate): string
    {
        $cleanId = strtoupper(trim($machineId));
        $salt = config('licensing.secret_salt');
        $sig = strtoupper(substr(hash_hmac('sha256', "{$cleanId}:{$expiryDate}", $salt), 0, 16));
        return "{$expiryDate}|{$sig}";
    }

    public function getIsExpiredAttribute(): bool
    {
        if ($this->status !== 'APPROVED' || !$this->expiry_date || $this->expiry_date === 'LIFETIME') {
            return false;
        }
        return $this->expiry_date < now()->toDateString();
    }
}
