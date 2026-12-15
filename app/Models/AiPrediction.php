<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiPrediction extends Model
{
    use HasFactory, BelongsToUser;

    protected $fillable = [
        'product_id',
        'predicted_daily_demand',
        'predicted_7day_demand',
        'predicted_30day_demand',
        'recommended_restock_qty',
        'safety_stock',
        'reorder_point',
        'days_until_stockout',
        'confidence_score',
        'trend_direction',
        'trend_slope',
        'model_name',
        'insight_summary',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'predicted_daily_demand' => 'decimal:2',
            'predicted_7day_demand' => 'decimal:2',
            'predicted_30day_demand' => 'decimal:2',
            'recommended_restock_qty' => 'integer',
            'safety_stock' => 'integer',
            'reorder_point' => 'integer',
            'days_until_stockout' => 'decimal:1',
            'confidence_score' => 'decimal:2',
            'trend_slope' => 'decimal:4',
            'generated_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
