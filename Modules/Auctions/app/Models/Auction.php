<?php

namespace Modules\Auctions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Catalog\Models\Product;
use Modules\Users\Models\User;
use Modules\Bidding\Models\Bid;
use Modules\Bidding\Models\ProxyBid;
use Modules\Bidding\Models\AuctionDeposit;
use Modules\Watchlist\Models\Watchlist;
use Modules\WinnerOffer\Models\WinnerOffer;
use Modules\Payments\Models\Invoice;
use Modules\Ratings\Models\Rating;

class Auction extends Model
{
    protected $fillable = [
        'product_id',
        'auction_type',
        'start_price',
        'minimum_increment',
        'reserve_price',
        'buy_now_price',
        'deposit_amount',
        'current_price',
        'price_drop_amount',
        'drop_interval_seconds',
        'floor_price',
        'start_time',
        'original_end_time',
        'end_time',
        'extension_count',
        'status',
        'winner_id',
        'cancelled_by',
        'cancellation_reason',
        'cancelled_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'start_price' => 'decimal:2',
            'minimum_increment' => 'decimal:2',
            'reserve_price' => 'decimal:2',
            'buy_now_price' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'current_price' => 'decimal:2',
            'price_drop_amount' => 'decimal:2',
            'floor_price' => 'decimal:2',
            'start_time' => 'datetime',
            'original_end_time' => 'datetime',
            'end_time' => 'datetime',
            'cancelled_at' => 'datetime',
            'ended_at' => 'datetime',
            'drop_interval_seconds' => 'integer',
            'extension_count' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    public function proxyBids(): HasMany
    {
        return $this->hasMany(ProxyBid::class);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(AuctionDeposit::class);
    }

    public function watchlists(): HasMany
    {
        return $this->hasMany(Watchlist::class);
    }

    public function winnerOffers(): HasMany
    {
        return $this->hasMany(WinnerOffer::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }
}
