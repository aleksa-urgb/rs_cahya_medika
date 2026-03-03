<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndicatorDataRequest;
use App\Models\AuditLog;
use App\Models\Indicator;
use App\Models\IndicatorData;
use App\Models\MonthlyReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndicatorController extends Controller
{
    // Dashboard admin
    public function dashboard(Request $request)
    {
        $user  = auth()->user();
        $year  = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        $indicators = Indicator::where('is_active', true)->orderBy('sort_order')->get();

        // My hospital's data for this period
        $myData = IndicatorData::with('indicator')
            ->where('user_id', $user->id)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->get()
            ->keyBy('indicator_id');

        // Build summary
        $summary = $this->buildSummary($indicators, $myData);

        // Trend last 6 months
        $trend = $this->getMyTrend($user->id);

        // Recent submissions
        $recentData = IndicatorData::with('indicator')
            ->where('user_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.admin.index', compact(
            'indicators', 'myData', 'summary', 'trend', 'recentData', 'year', 'month'
        ));
    }

    // List all indicator data
    public function index(Request $request)
    {
        $user  = auth()->user();
        $year  = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        $indicators = Indicator::where('is_active', true)->orderBy('sort_order')->get();
        $data = IndicatorData::with(['indicator', 'verifier'])
            ->where('user_id', $user->id)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->get()
            ->keyBy('indicator_id');

        return view('dashboard.admin.indicator.index', compact('indicators', 'data', 'year', 'month'));
    }

    // Show create form
    public function create(Request $request)
    {
        $indicators = Indicator::where('is_active', true)->orderBy('sort_order')->get();
        $indicatorId = $request->input('indicator_id');
        $selectedIndicator = $indicatorId ? Indicator::find($indicatorId) : null;

        return view('dashboard.admin.indicator.create', compact('indicators', 'selectedIndicator'));
    }

    // Store indicator data
    public function store(IndicatorDataRequest $request)
    {
        $user = auth()->user();
        $validated = $request->validated();
        $indicator = Indicator::findOrFail($validated['indicator_id']);

        // Check for duplicate
        $existing = IndicatorData::where('user_id', $user->id)
            ->where('indicator_id', $validated['indicator_id'])
            ->where('period_year', $validated['period_year'])
            ->where('period_month', $validated['period_month'])
            ->first();

        if ($existing) {
            return back()->withErrors([
                'indicator_id' => 'Data untuk indikator, tahun, dan bulan ini sudah ada. Silakan edit data yang ada.',
            ])->withInput();
        }

        // Calculate value
        $value = $validated['denominator'] > 0
            ? round(($validated['numerator'] / $validated['denominator']) * 100, 2)
            : 0;

        $indicatorData = IndicatorData::create([
            'user_id'      => $user->id,
            'indicator_id' => $validated['indicator_id'],
            'period_year'  => $validated['period_year'],
            'period_month' => $validated['period_month'],
            'numerator'    => $validated['numerator'],
            'denominator'  => $validated['denominator'],
            'value'        => $value,
            'notes'        => $validated['notes'],
            'data_source'  => $validated['data_source'],
            'status'       => 'draft',
        ]);

        AuditLog::record('CREATE_INDICATOR_DATA', 'IndicatorData', $indicatorData->id, null, $validated);

        return redirect()->route('admin.indicators.index', [
            'year'  => $validated['period_year'],
            'month' => $validated['period_month'],
        ])->with('success', "Data indikator {$indicator->short_name} berhasil disimpan. Nilai: {$value}%");
    }

    // Show edit form
    public function edit(IndicatorData $indicatorData)
    {
        $this->authorizeData($indicatorData);

        if ($indicatorData->status === 'verified') {
            return back()->withErrors(['error' => 'Data yang sudah terverifikasi tidak dapat diedit.']);
        }

        $indicators = Indicator::where('is_active', true)->orderBy('sort_order')->get();
        return view('dashboard.admin.indicator.edit', compact('indicatorData', 'indicators'));
    }

    // Update indicator data
    public function update(IndicatorDataRequest $request, IndicatorData $indicatorData)
    {
        $this->authorizeData($indicatorData);

        if ($indicatorData->status === 'verified') {
            return back()->withErrors(['error' => 'Data yang sudah terverifikasi tidak dapat diedit.']);
        }

        $validated = $request->validated();
        $oldValues = $indicatorData->toArray();

        $value = $validated['denominator'] > 0
            ? round(($validated['numerator'] / $validated['denominator']) * 100, 2)
            : 0;

        $indicatorData->update([
            'numerator'   => $validated['numerator'],
            'denominator' => $validated['denominator'],
            'value'       => $value,
            'notes'       => $validated['notes'],
            'data_source' => $validated['data_source'],
            'status'      => 'draft',
        ]);

        AuditLog::record('UPDATE_INDICATOR_DATA', 'IndicatorData', $indicatorData->id, $oldValues, $validated);

        return redirect()->route('admin.indicators.index', [
            'year'  => $indicatorData->period_year,
            'month' => $indicatorData->period_month,
        ])->with('success', 'Data indikator berhasil diperbarui.');
    }

    // Submit data for verification
    public function submit(IndicatorData $indicatorData)
    {
        $this->authorizeData($indicatorData);

        $indicatorData->update(['status' => 'submitted']);
        AuditLog::record('SUBMIT_INDICATOR_DATA', 'IndicatorData', $indicatorData->id);

        return back()->with('success', 'Data berhasil diajukan untuk verifikasi.');
    }

    // Submit all data for a period
    public function submitPeriod(Request $request)
    {
        $request->validate([
            'period_year'  => 'required|integer',
            'period_month' => 'required|integer|min:1|max:12',
        ]);

        $user = auth()->user();
        $count = IndicatorData::where('user_id', $user->id)
            ->where('period_year', $request->period_year)
            ->where('period_month', $request->period_month)
            ->where('status', 'draft')
            ->update(['status' => 'submitted']);

        AuditLog::record('SUBMIT_PERIOD', null, null, null, [
            'year' => $request->period_year, 'month' => $request->period_month, 'count' => $count
        ]);

        return back()->with('success', "{$count} data berhasil diajukan untuk verifikasi.");
    }

    // Show indicator detail/history
    public function show(Indicator $indicator)
    {
        $user = auth()->user();
        $history = IndicatorData::where('user_id', $user->id)
            ->where('indicator_id', $indicator->id)
            ->orderBy('period_year', 'desc')
            ->orderBy('period_month', 'desc')
            ->paginate(12);

        $chartData = IndicatorData::where('user_id', $user->id)
            ->where('indicator_id', $indicator->id)
            ->where('status', '!=', 'draft')
            ->orderBy('period_year')
            ->orderBy('period_month')
            ->limit(12)
            ->get();

        return view('dashboard.admin.indicator.show', compact('indicator', 'history', 'chartData'));
    }

    // Reports
    public function report(Request $request)
    {
        $user  = auth()->user();
        $year  = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        $indicators = Indicator::where('is_active', true)->orderBy('sort_order')->get();
        $data = IndicatorData::with('indicator')
            ->where('user_id', $user->id)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->get()
            ->keyBy('indicator_id');

        $summary = $this->buildSummary($indicators, $data);

        return view('dashboard.admin.report', compact('indicators', 'data', 'summary', 'year', 'month'));
    }

    private function buildSummary($indicators, $myData): array
    {
        $achieved = 0;
        $total    = $indicators->count();
        $totalValue = 0;
        $count = 0;

        foreach ($indicators as $ind) {
            $d = $myData->get($ind->id);
            if ($d && $d->value !== null) {
                if ($ind->meetsTarget($d->value)) $achieved++;
                $totalValue += $d->value;
                $count++;
            }
        }

        return [
            'total'        => $total,
            'achieved'     => $achieved,
            'not_achieved' => $total - $achieved,
            'filled'       => $count,
            'empty'        => $total - $count,
            'avg_value'    => $count > 0 ? round($totalValue / $count, 2) : 0,
            'rate'         => $total > 0 ? round(($achieved / $total) * 100, 1) : 0,
        ];
    }

    private function getMyTrend(int $userId): array
    {
        $months = [];
        $monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                       'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        for ($i = 5; $i >= 0; $i--) {
            $date  = now()->subMonths($i);
            $year  = $date->year;
            $month = $date->month;
            $avg = IndicatorData::where('user_id', $userId)
                ->where('period_year', $year)
                ->where('period_month', $month)
                ->where('value', '>', 0)
                ->avg('value') ?? 0;

            $achieved = 0;
            $rows = IndicatorData::with('indicator')
                ->where('user_id', $userId)
                ->where('period_year', $year)
                ->where('period_month', $month)
                ->get();
            foreach ($rows as $row) {
                if ($row->value !== null && $row->indicator->meetsTarget($row->value)) $achieved++;
            }

            $months[] = [
                'label'    => $monthNames[$month] . ' ' . $year,
                'avg'      => round($avg, 2),
                'achieved' => $achieved,
            ];
        }
        return $months;
    }

    private function authorizeData(IndicatorData $data): void
    {
        if ($data->user_id !== auth()->id() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
    }
}
