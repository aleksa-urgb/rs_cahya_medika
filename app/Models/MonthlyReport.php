<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'period_year',
        'period_month',
        'total_indicators',
        'achieved_indicators',
        'overall_score',
        'status',
        'submitted_at',
        'notes',
    ];

    protected $casts = [
        'period_year'          => 'integer',
        'period_month'         => 'integer',
        'total_indicators'     => 'integer',
        'achieved_indicators'  => 'integer',
        'overall_score'        => 'float',
        'submitted_at'         => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getAchievementRateAttribute(): float
    {
        if ($this->total_indicators == 0) return 0;
        return round(($this->achieved_indicators / $this->total_indicators) * 100, 2);
    }

    public function getPeriodLabelAttribute(): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return ($months[$this->period_month] ?? '-') . ' ' . $this->period_year;
    }
}
