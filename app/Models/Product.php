<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory, BelongsToUser;

    protected $fillable = [
        'category_id',
        'supplier_id',
        'sku',
        'name',
        'unit',
        'buy_price',
        'sell_price',
        'stock',
        'min_stock',
        'lead_time_days',
    ];

    protected function casts(): array
    {
        return [
            'buy_price' => 'decimal:2',
            'sell_price' => 'decimal:2',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'lead_time_days' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function aiPredictions(): HasMany
    {
        return $this->hasMany(AiPrediction::class);
    }

    public function latestPrediction(): HasOne
    {
        return $this->hasOne(AiPrediction::class)->latestOfMany();
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->sell_price <= 0) {
            return 0;
        }
        return round((($this->sell_price - $this->buy_price) / $this->sell_price) * 100, 1);
    }

    public function getStockAssetValueAttribute(): float
    {
        return (float) ($this->stock * $this->buy_price);
    }
}
