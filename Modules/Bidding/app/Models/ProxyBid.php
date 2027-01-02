<?php

namespace Modules\Bidding\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auctions\Models\Auction;
use Modules\Users\Models\User;

class ProxyBid extends Model
{
    protected $fillable = [
        'auction_id',
        'buyer_id',
        'maximum_bid',
        'is_active',
        'limit_set_at',
    ];

    protected function casts(): array
    {
        return [
            'maximum_bid' => 'decimal:2',
            'is_active' => 'boolean',
            'limit_set_at' => 'datetime',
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
}
