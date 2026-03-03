<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indicator extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'short_name',
        'description',
        'formula',
        'numerator_label',
        'denominator_label',
        'unit',
        'target_value',
        'target_operator',  // '>=' or '<='
        'target_label',
        'category',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'target_value'  => 'float',
        'is_active'     => 'boolean',
        'sort_order'    => 'integer',
    ];

    // Relationships
    public function indicatorData()
    {
        return $this->hasMany(IndicatorData::class);
    }

    // Calculate achievement for given numerator and denominator
    public function calculate(float $numerator, float $denominator): ?float
    {
        if ($denominator == 0) {
            return null;
        }
        return round(($numerator / $denominator) * 100, 2);
    }

    // Check if value meets target
    public function meetsTarget(float $value): bool
    {
        return match ($this->target_operator) {
            '>='    => $value >= $this->target_value,
            '<='    => $value <= $this->target_value,
            '>'     => $value > $this->target_value,
            '<'     => $value < $this->target_value,
            default => $value >= $this->target_value,
        };
    }

    // Get status label
    public function getStatus(float $value): string
    {
        return $this->meetsTarget($value) ? 'Tercapai' : 'Belum Tercapai';
    }

    // Get color class based on performance
    public function getColorClass(float $value): string
    {
        if ($this->target_operator === '<=') {
            if ($value <= $this->target_value) return 'success';
            if ($value <= $this->target_value * 1.5) return 'warning';
            return 'danger';
        } else {
            if ($value >= $this->target_value) return 'success';
            if ($value >= $this->target_value * 0.8) return 'warning';
            return 'danger';
        }
    }
}
