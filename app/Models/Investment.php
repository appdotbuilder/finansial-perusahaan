<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Investment
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $symbol
 * @property int $quantity
 * @property float $purchase_price
 * @property float $current_price
 * @property string $purchase_date
 * @property float $total_invested
 * @property float $current_value
 * @property float $unrealized_gain_loss
 * @property float $realized_gain_loss
 * @property string|null $notes
 * @property int $managed_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $manager
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Investment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Investment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Investment query()
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereCurrentPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereCurrentValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereManagedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment wherePurchaseDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment wherePurchasePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereRealizedGainLoss($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereSymbol($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereTotalInvested($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereUnrealizedGainLoss($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Investment whereUpdatedAt($value)
 * @method static \Database\Factories\InvestmentFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Investment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'type',
        'symbol',
        'quantity',
        'purchase_price',
        'current_price',
        'purchase_date',
        'total_invested',
        'current_value',
        'unrealized_gain_loss',
        'realized_gain_loss',
        'notes',
        'managed_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'purchase_date' => 'date',
        'quantity' => 'integer',
        'purchase_price' => 'decimal:4',
        'current_price' => 'decimal:4',
        'total_invested' => 'decimal:2',
        'current_value' => 'decimal:2',
        'unrealized_gain_loss' => 'decimal:2',
        'realized_gain_loss' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user managing this investment.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'managed_by');
    }

    /**
     * Update current value and unrealized gain/loss based on current price.
     *
     * @return void
     */
    public function updateCurrentValue(): void
    {
        $currentValue = $this->quantity * $this->current_price;
        $unrealizedGainLoss = $currentValue - $this->total_invested;
        
        $this->update([
            'current_value' => $currentValue,
            'unrealized_gain_loss' => $unrealizedGainLoss,
        ]);
    }

    /**
     * Get the return percentage for this investment.
     *
     * @return float
     */
    public function getReturnPercentage(): float
    {
        if ($this->total_invested === 0.0) {
            return 0;
        }
        
        return ($this->unrealized_gain_loss / $this->total_invested) * 100;
    }
}