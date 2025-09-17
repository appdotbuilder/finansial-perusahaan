<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Asset
 *
 * @property int $id
 * @property string $name
 * @property string $asset_code
 * @property string $category
 * @property float $purchase_price
 * @property string $purchase_date
 * @property int $useful_life_years
 * @property string $depreciation_method
 * @property float $accumulated_depreciation
 * @property float $current_value
 * @property string|null $description
 * @property string|null $location
 * @property string $status
 * @property string|null $disposal_date
 * @property float|null $disposal_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Asset newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Asset newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Asset query()
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereAccumulatedDepreciation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereAssetCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereCurrentValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereDepreciationMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereDisposalDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereDisposalValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset wherePurchaseDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset wherePurchasePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Asset whereUsefulLifeYears($value)
 * @method static \Database\Factories\AssetFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Asset extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'asset_code',
        'category',
        'purchase_price',
        'purchase_date',
        'useful_life_years',
        'depreciation_method',
        'accumulated_depreciation',
        'current_value',
        'description',
        'location',
        'status',
        'disposal_date',
        'disposal_value',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'purchase_date' => 'date',
        'disposal_date' => 'date',
        'purchase_price' => 'decimal:2',
        'accumulated_depreciation' => 'decimal:2',
        'current_value' => 'decimal:2',
        'disposal_value' => 'decimal:2',
        'useful_life_years' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Calculate annual depreciation for this asset.
     *
     * @return float
     */
    public function calculateAnnualDepreciation(): float
    {
        if ($this->depreciation_method === 'straight_line') {
            return $this->purchase_price / $this->useful_life_years;
        }
        
        // Declining balance method (simplified)
        $rate = 2 / $this->useful_life_years;
        return ($this->purchase_price - $this->accumulated_depreciation) * $rate;
    }

    /**
     * Update depreciation based on current date.
     *
     * @return void
     */
    public function updateDepreciation(): void
    {
        $yearsOwned = now()->diffInYears($this->purchase_date);
        $annualDepreciation = $this->calculateAnnualDepreciation();
        $totalDepreciation = min($annualDepreciation * $yearsOwned, $this->purchase_price);
        
        $this->update([
            'accumulated_depreciation' => $totalDepreciation,
            'current_value' => $this->purchase_price - $totalDepreciation,
        ]);
    }
}