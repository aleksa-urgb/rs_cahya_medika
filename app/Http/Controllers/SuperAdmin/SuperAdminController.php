<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Indicator;
use App\Models\IndicatorData;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SuperAdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $year  = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        $indicators       = Indicator::where('is_active', true)->orderBy('sort_order')->get();
        $allHospitals     = User::where('role', 'admin')->where('is_active', true)->get();
        $nationalData     = $this->getNationalData($year, $month, $indicators);
        $hospitalCompliance = $this->getHospitalCompliance($year, $month, $allHospitals, $indicators);
        $trend            = $this->getNationalTrend(12);

        $stats = [
            'total_hospitals'   => $allHospitals->count(),
            'total_users'       => User::count(),
            'total_submissions' => IndicatorData::where('period_year', $year)->where('period_month', $month)->count(),
            'verified_count'    => IndicatorData::where('period_year', $year)->where('period_month', $month)->where('status', 'verified')->count(),
            'pending_count'     => IndicatorData::where('status', 'submitted')->count(),
        ];

        $auditLogs = AuditLog::with('user')->orderBy('created_at', 'desc')->limit(15)->get();

        return view('dashboard.superadmin.index', compact(
            'indicators','nationalData','hospitalCompliance','trend','stats','auditLogs','year','month'
        ));
    }

    public function users(Request $request)
    {
        $query = User::withTrashed();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('hospital_name','like',"%$s%"));
        }
        if ($request->filled('role'))   $query->where('role', $request->role);
        if ($request->filled('status')) $query->where('is_active', $request->status == '1');
        $users = $query->orderBy('role')->orderBy('name')->paginate(20);
        return view('dashboard.superadmin.users.index', compact('users'));
    }

    public function createUser() { return view('dashboard.superadmin.users.create'); }

    public function storeUser(Request $request)
    {
        $v = $request->validate([
            'name'          => ['required','string','max:255'],
            'email'         => ['required','string','email','max:255','unique:users'],
            'role'          => ['required','in:superadmin,admin,user'],
            'hospital_name' => ['nullable','string','max:255'],
            'hospital_code' => ['nullable','string','max:20','unique:users'],
            'phone'         => ['nullable','string','max:20'],
            'password'      => ['required', Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
        ]);
        $user = User::create([
            'name'          => strip_tags($v['name']),
            'email'         => $v['email'],
            'password'      => Hash::make($v['password']),
            'role'          => $v['role'],
            'hospital_name' => isset($v['hospital_name']) ? strip_tags($v['hospital_name']) : null,
            'hospital_code' => isset($v['hospital_code']) ? strtoupper($v['hospital_code']) : null,
            'phone'         => $v['phone'] ?? null,
            'is_active'     => true,
        ]);
        AuditLog::record('CREATE_USER','User',$user->id,null,['name'=>$user->name,'role'=>$user->role]);
        return redirect()->route('superadmin.users')->with('success','Pengguna berhasil dibuat.');
    }

    public function editUser(User $user) { return view('dashboard.superadmin.users.edit', compact('user')); }

    public function updateUser(Request $request, User $user)
    {
        $v = $request->validate([
            'name'          => ['required','string','max:255'],
            'email'         => ['required','string','email','max:255','unique:users,email,'.$user->id],
            'role'          => ['required','in:superadmin,admin,user'],
            'hospital_name' => ['nullable','string','max:255'],
            'hospital_code' => ['nullable','string','max:20'],
            'phone'         => ['nullable','string','max:20'],
            'password'      => ['nullable', Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
        ]);
        $data = ['name'=>strip_tags($v['name']),'email'=>$v['email'],'role'=>$v['role'],
                 'hospital_name'=>isset($v['hospital_name'])?strip_tags($v['hospital_name']):null,
                 'hospital_code'=>isset($v['hospital_code'])?strtoupper($v['hospital_code']):null,
                 'phone'=>$v['phone']??null,'is_active'=>$request->boolean('is_active')];
        if (!empty($v['password'])) $data['password'] = Hash::make($v['password']);
        $user->update($data);
        AuditLog::record('UPDATE_USER','User',$user->id);
        return redirect()->route('superadmin.users')->with('success','Data pengguna berhasil diperbarui.');
    }

    public function toggleUser(User $user)
    {
        if ($user->id === auth()->id()) return back()->withErrors(['error'=>'Tidak dapat menonaktifkan akun sendiri.']);
        $user->update(['is_active'=>!$user->is_active]);
        AuditLog::record($user->is_active?'ACTIVATE_USER':'DEACTIVATE_USER','User',$user->id);
        return back()->with('success','Status pengguna berhasil diubah.');
    }

    public function pendingVerifications()
    {
        $pending = IndicatorData::with(['user','indicator'])->where('status','submitted')->orderBy('updated_at')->paginate(20);
        return view('dashboard.superadmin.verification', compact('pending'));
    }

    public function verify(Request $request, IndicatorData $data)
    {
        $request->validate(['action'=>'required|in:verify,reject','notes'=>'nullable|string|max:500']);
        $status = $request->action==='verify'?'verified':'rejected';
        $data->update(['status'=>$status,'verified_by'=>auth()->id(),'verified_at'=>now()]);
        AuditLog::record(strtoupper($status).'_DATA','IndicatorData',$data->id);
        return back()->with('success', $status==='verified'?'Data berhasil diverifikasi.':'Data telah ditolak.');
    }

    public function nationalReport(Request $request)
    {
        $year  = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));
        $indicators = Indicator::where('is_active',true)->orderBy('sort_order')->get();
        $hospitals  = User::where('role','admin')->where('is_active',true)->orderBy('hospital_name')->get();
        $matrix = [];
        foreach ($hospitals as $h) {
            $matrix[$h->id] = ['hospital'=>$h, 'data'=>IndicatorData::where('user_id',$h->id)->where('period_year',$year)->where('period_month',$month)->get()->keyBy('indicator_id')];
        }
        return view('dashboard.superadmin.national-report', compact('indicators','matrix','year','month'));
    }

    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user');
        if ($request->filled('user_id'))  $query->where('user_id',$request->user_id);
        if ($request->filled('action'))   $query->where('action','like','%'.$request->action.'%');
        if ($request->filled('date_from')) $query->whereDate('created_at','>=',$request->date_from);
        if ($request->filled('date_to'))  $query->whereDate('created_at','<=',$request->date_to);
        $logs  = $query->orderBy('created_at','desc')->paginate(50);
        $users = User::orderBy('name')->get(['id','name','email','role']);
        return view('dashboard.superadmin.audit-logs', compact('logs','users'));
    }

    public function indicators()
    {
        $indicators = Indicator::orderBy('sort_order')->get();
        return view('dashboard.superadmin.indicators', compact('indicators'));
    }

    public function updateIndicatorTarget(Request $request, Indicator $indicator)
    {
        $v = $request->validate(['target_value'=>['required','numeric','min:0','max:100'],'target_operator'=>['required','in:>=,<=,>,<'],'target_label'=>['required','string','max:50']]);
        $indicator->update($v);
        AuditLog::record('UPDATE_TARGET','Indicator',$indicator->id,null,$v);
        return back()->with('success','Target indikator berhasil diperbarui.');
    }

    private function getNationalData($year,$month,$indicators): array
    {
        $data=[];
        foreach ($indicators as $ind) {
            $rows = IndicatorData::where('indicator_id',$ind->id)->where('period_year',$year)->where('period_month',$month)->where('status','verified')->get();
            $num=$rows->sum('numerator'); $den=$rows->sum('denominator');
            $val=$den>0?round(($num/$den)*100,2):null;
            $data[$ind->id]=['indicator'=>$ind,'value'=>$val,'count'=>$rows->count(),'meets_target'=>$val!==null?$ind->meetsTarget($val):null,'color_class'=>$val!==null?$ind->getColorClass($val):'secondary'];
        }
        return $data;
    }

    private function getHospitalCompliance($year,$month,$hospitals,$indicators): array
    {
        $result=[];
        foreach ($hospitals as $h) {
            $achieved=0;$filled=0;
            foreach ($indicators as $ind) {
                $d=IndicatorData::where('user_id',$h->id)->where('indicator_id',$ind->id)->where('period_year',$year)->where('period_month',$month)->where('status','verified')->first();
                if($d&&$d->value!==null){$filled++;if($ind->meetsTarget($d->value))$achieved++;}
            }
            $result[]=['hospital'=>$h,'achieved'=>$achieved,'filled'=>$filled,'total'=>$indicators->count(),'rate'=>$indicators->count()>0?round(($achieved/$indicators->count())*100,1):0];
        }
        usort($result,fn($a,$b)=>$b['rate']<=>$a['rate']);
        return $result;
    }

    private function getNationalTrend(int $n=6): array
    {
        $data=[];$mn=['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        for($i=$n-1;$i>=0;$i--){
            $d=now()->subMonths($i);$y=$d->year;$m=$d->month;
            $rows=IndicatorData::with('indicator')->where('period_year',$y)->where('period_month',$m)->where('status','verified')->get();
            $achieved=0;$total=0;$sum=0;
            foreach($rows as $r){$total++;$sum+=$r->value??0;if($r->value!==null&&$r->indicator->meetsTarget($r->value))$achieved++;}
            $data[]=['label'=>$mn[$m].' '.$y,'avg'=>$total>0?round($sum/$total,2):0,'achieved'=>$achieved,'total'=>$total];
        }
        return $data;
    }
}
