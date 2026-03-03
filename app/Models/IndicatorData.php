<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IndicatorData extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'indicator_id',
        'period_year',
        'period_month',
        'numerator',
        'denominator',
        'value',
        'notes',
        'data_source',
        'verified_by',
        'verified_at',
        'status',   // draft, submitted, verified, rejected
    ];

    protected $casts = [
        'numerator'   => 'float',
        'denominator' => 'float',
        'value'       => 'float',
        'verified_at' => 'datetime',
        'period_year' => 'integer',
        'period_month'=> 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function indicator()
    {
        return $this->belongsTo(Indicator::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Computed attribute
    public function getCalculatedValueAttribute(): ?float
    {
        if ($this->denominator == 0) return null;
        return round(($this->numerator / $this->denominator) * 100, 2);
    }

    public function getMeetsTargetAttribute(): bool
    {
        if ($this->value === null) return false;
        return $this->indicator->meetsTarget($this->value);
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

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'draft'     => '<span class="badge bg-secondary">Draft</span>',
            'submitted' => '<span class="badge bg-info">Diajukan</span>',
            'verified'  => '<span class="badge bg-success">Terverifikasi</span>',
            'rejected'  => '<span class="badge bg-danger">Ditolak</span>',
            default     => '<span class="badge bg-secondary">-</span>',
        };
    }
}
