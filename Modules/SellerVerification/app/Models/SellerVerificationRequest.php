<?php

namespace Modules\SellerVerification\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Users\Models\User;
use Modules\Catalog\Models\Media;

class SellerVerificationRequest extends Model
{
    protected $fillable = [
        'user_id',
        'identity_document_media_id',
        'selfie_media_id',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function identityDocument(): BelongsTo
    {
        return $this->belongsTo(
            Media::class,
            'identity_document_media_id'
        );
    }

    public function selfie(): BelongsTo
    {
        return $this->belongsTo(
            Media::class,
            'selfie_media_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }
}
