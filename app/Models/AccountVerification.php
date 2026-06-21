<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountVerification extends Model
{
    protected $fillable = [
        'user_id', 'nik', 'ktp_path', 'photo_path',
        'status', 'rejection_reason', 'verified_by', 'verified_at'
    ];

    // Enterprise Security: NIK otomatis di-encrypt saat masuk DB, dan di-decrypt saat dipanggil
    protected $casts = [
        'nik' => 'encrypted',
        'verified_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
