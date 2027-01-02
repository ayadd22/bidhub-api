<?php

namespace Modules\Bidding\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Auctions\Models\Auction;
use Modules\Users\Models\User;
use Modules\Wallet\Models\WalletTransaction;

class AuctionDeposit extends Model
{
    protected $fillable = [
        'auction_id',
        'buyer_id',
        'amount',
        'status',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'resolved_at' => 'datetime',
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

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(
            WalletTransaction::class,
            'auction_deposit_id'
        );
    }
}
