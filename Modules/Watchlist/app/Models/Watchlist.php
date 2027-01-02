<?php

namespace Modules\Watchlist\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auctions\Models\Auction;
use Modules\Users\Models\User;

class Watchlist extends Model
{
    protected $fillable = [
        'user_id',
        'auction_id',
    ];

    public const UPDATED_AT = null;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }
}
