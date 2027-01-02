<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\SellerVerification\Models\SellerVerificationRequest;
use Modules\Users\Models\User;

class Media extends Model
{
    protected $fillable = [
        'product_id',
        'purpose',
        'storage_key',
        'visibility',
        'is_primary',
        'mime_type',
        'file_size',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'file_size' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function avatarUsers(): HasMany
    {
        return $this->hasMany(User::class, 'avatar_media_id');
    }

    public function categoryIcons(): HasMany
    {
        return $this->hasMany(Category::class, 'icon_media_id');
    }

    public function identityVerificationRequests(): HasMany
    {
        return $this->hasMany(
            SellerVerificationRequest::class,
            'identity_document_media_id'
        );
    }

    public function selfieVerificationRequests(): HasMany
    {
        return $this->hasMany(
            SellerVerificationRequest::class,
            'selfie_media_id'
        );
    }
}
