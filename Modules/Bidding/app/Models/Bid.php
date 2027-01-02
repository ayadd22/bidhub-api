<?php

namespace Modules\Bidding\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Auctions\Models\Auction;
use Modules\Users\Models\User;
use Modules\WinnerOffer\Models\WinnerOffer;

class Bid extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'auction_id',
        'buyer_id',
        'amount',
        'min_bid',
        'max_bid',
        'bid_type',
        'placed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'min_bid' => 'decimal:2',
            'max_bid' => 'decimal:2',
            'placed_at' => 'datetime',
        ];
    }

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function winnerOffers(): HasMany
    {
        return $this->hasMany(WinnerOffer::class);
    }
}
