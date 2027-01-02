<?php

namespace Modules\Payments\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Auctions\Models\Auction;
use Modules\Users\Models\User;
use Modules\WinnerOffer\Models\WinnerOffer;
use Modules\Wallet\Models\WalletTransaction;
use Modules\Ratings\Models\Rating;

class Invoice extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'winner_offer_id',
        'auction_id',
        'buyer_id',
        'seller_id',
        'final_price',
        'commission_rate',
        'commission',
        'deposit_deduction',
        'amount_due',
        'status',
        'issued_at',
        'due_at',
        'paid_at',
        'delivery_confirmed_at',
        'receipt_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'final_price' => 'decimal:2',
            'commission_rate' => 'decimal:4',
            'commission' => 'decimal:2',
            'deposit_deduction' => 'decimal:2',
            'amount_due' => 'decimal:2',
            'issued_at' => 'datetime',
            'due_at' => 'datetime',
            'paid_at' => 'datetime',
            'delivery_confirmed_at' => 'datetime',
            'receipt_confirmed_at' => 'datetime',
        ];
    }

    public function winnerOffer(): BelongsTo
    {
        return $this->belongsTo(WinnerOffer::class);
    }

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function rating(): HasOne
    {
        return $this->hasOne(Rating::class);
    }
}
