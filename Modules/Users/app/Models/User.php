<?php

namespace Modules\Users\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Auctions\Models\Auction;
use Modules\Bidding\Models\AuctionDeposit;
use Modules\Bidding\Models\Bid;
use Modules\Bidding\Models\ProxyBid;
use Modules\Catalog\Models\Media;
use Modules\Catalog\Models\Product;
use Modules\Moderation\Models\Report;
use Modules\Notifications\Models\Notification;
use Modules\Payments\Models\Invoice;
use Modules\Ratings\Models\Rating;
use Modules\SellerVerification\Models\SellerVerificationRequest;
use Modules\Wallet\Models\Wallet;
use Modules\Watchlist\Models\Watchlist;
use Modules\Moderation\Models\AuditLog;
use Modules\Moderation\Models\PlatformSetting;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar_media_id',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function avatarMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'avatar_media_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withPivot('assigned_at');
    }

    public function sellerVerificationRequests(): HasMany
    {
        return $this->hasMany(SellerVerificationRequest::class);
    }

    public function reviewedVerificationRequests(): HasMany
    {
        return $this->hasMany(
            SellerVerificationRequest::class,
            'reviewed_by'
        );
    }


    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'actor_id');
    }

    public function updatedPlatformSettings(): HasMany
    {
        return $this->hasMany(PlatformSetting::class, 'updated_by');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function sellerAuctions()
    {
        return $this->hasManyThrough(
            Auction::class,
            Product::class,
            'seller_id',
            'product_id',
            'id',
            'id'
        );
    }

    public function wonAuctions(): HasMany
    {
        return $this->hasMany(Auction::class, 'winner_id');
    }

    public function cancelledAuctions(): HasMany
    {
        return $this->hasMany(Auction::class, 'cancelled_by');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'buyer_id');
    }

    public function proxyBids(): HasMany
    {
        return $this->hasMany(ProxyBid::class, 'buyer_id');
    }

    public function auctionDeposits(): HasMany
    {
        return $this->hasMany(AuctionDeposit::class, 'buyer_id');
    }

    public function watchlists(): HasMany
    {
        return $this->hasMany(Watchlist::class);
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function buyerInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'buyer_id');
    }

    public function sellerInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'seller_id');
    }

    public function buyerRatings(): HasMany
    {
        return $this->hasMany(Rating::class, 'buyer_id');
    }

    public function sellerRatings(): HasMany
    {
        return $this->hasMany(Rating::class, 'seller_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function submittedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function reviewedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'reviewed_by');
    }
}
