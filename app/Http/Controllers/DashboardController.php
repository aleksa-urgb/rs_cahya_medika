<?php

namespace App\Http\Controllers;

use App\Models\Indicator;
use App\Models\IndicatorData;
use App\Models\MonthlyReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $year  = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        $indicators = Indicator::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Aggregate data across all hospitals
        $aggregatedData = $this->getAggregatedData($year, $month, $indicators);

        // National trend (last 6 months)
        $trend = $this->getNationalTrend();

        // Summary stats
        $stats = Cache::remember("dashboard_stats_{$year}_{$month}", 300, function () use ($year, $month) {
            return [
                'total_hospitals'    => User::where('role', 'admin')->where('is_active', true)->count(),
                'total_submissions'  => IndicatorData::where('period_year', $year)
                    ->where('period_month', $month)
                    ->where('status', '!=', 'draft')
                    ->distinct('user_id')
                    ->count('user_id'),
                'avg_achievement'    => IndicatorData::where('period_year', $year)
                    ->where('period_month', $month)
                    ->where('status', 'verified')
                    ->avg('value') ?? 0,
            ];
        });

        return view('dashboard.general', compact(
            'indicators',
            'aggregatedData',
            'trend',
            'stats',
            'year',
            'month'
        ));
    }

    private function getAggregatedData(int $year, int $month, $indicators): array
    {
        $data = [];
        foreach ($indicators as $indicator) {
            $rows = IndicatorData::where('indicator_id', $indicator->id)
                ->where('period_year', $year)
                ->where('period_month', $month)
                ->where('status', 'verified')
                ->get();

            $totalNumerator   = $rows->sum('numerator');
            $totalDenominator = $rows->sum('denominator');
            $value            = $totalDenominator > 0
                ? round(($totalNumerator / $totalDenominator) * 100, 2)
                : null;

            $data[$indicator->id] = [
                'indicator'    => $indicator,
                'value'        => $value,
                'count'        => $rows->count(),
                'meets_target' => $value !== null ? $indicator->meetsTarget($value) : null,
                'color_class'  => $value !== null ? $indicator->getColorClass($value) : 'secondary',
            ];
        }
        return $data;
    }

    private function getNationalTrend(): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date     = now()->subMonths($i);
            $year     = $date->year;
            $month    = $date->month;
            $monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                           'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $avg = IndicatorData::where('period_year', $year)
                ->where('period_month', $month)
                ->where('status', 'verified')
                ->avg('value') ?? 0;

            $months[] = [
                'label' => $monthNames[$month] . ' ' . $year,
                'value' => round($avg, 2),
            ];
        }
        return $months;
    }
}
