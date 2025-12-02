<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Payment;
use App\Models\Due;
use App\Models\Wilayah;
use App\Models\Lingkungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::where('role', 'umat')->count(),
            'total_bendahara' => User::where('role', 'bendahara')->count(),
            'total_wilayah' => Wilayah::count(),
            'total_lingkungan' => Lingkungan::count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'approved_payments_this_month' => Payment::where('status', 'approved')
                ->whereMonth('verified_at', date('m'))
                ->whereYear('verified_at', date('Y'))
                ->count(),
            'total_revenue_this_month' => Payment::where('status', 'approved')
                ->whereMonth('verified_at', date('m'))
                ->whereYear('verified_at', date('Y'))
                ->sum('amount'),
            'total_revenue_this_year' => Payment::where('status', 'approved')
                ->whereYear('verified_at', date('Y'))
                ->sum('amount'),
        ];

        // Recent payments
        $recent_payments = Payment::with(['user', 'due'])
            ->latest('submitted_at')
            ->take(10)
            ->get();

        // Monthly revenue chart data
        $monthly_revenue = Payment::where('status', 'approved')
            ->whereYear('verified_at', date('Y'))
            ->select(
                DB::raw('MONTH(verified_at) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Fill missing months with 0
        $chart_data = [];
        for ($i = 1; $i <= 12; $i++) {
            $chart_data[] = $monthly_revenue[$i] ?? 0;
        }

        return view('admin.dashboard', compact('stats', 'recent_payments', 'chart_data'));
    }

    // Manage Umat
    public function umatIndex()
    {
        $users = User::with(['wilayah', 'lingkungan'])
            ->where('role', 'umat')
            ->latest()
            ->paginate(20);
        
        return view('admin.umat.index', compact('users'));
    }

    public function umatCreate()
    {
        $wilayahs = Wilayah::orderBy('nama')->get();
        $lingkungans = Lingkungan::with('wilayah')->orderBy('nama')->get();
        
        return view('admin.umat.create', compact('wilayahs', 'lingkungans'));
    }

    public function umatStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'wilayah_id' => 'required|exists:wilayah,id',
            'lingkungan_id' => 'required|exists:lingkungan,id',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['role'] = 'umat';
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        User::create($validated);

        return redirect()->route('admin.umat.index')->with('success', 'Data umat berhasil ditambahkan');
    }

    public function umatEdit($id)
    {
        $user = User::findOrFail($id);
        $wilayahs = Wilayah::orderBy('nama')->get();
        $lingkungans = Lingkungan::with('wilayah')->orderBy('nama')->get();
        
        return view('admin.umat.edit', compact('user', 'wilayahs', 'lingkungans'));
    }

    public function umatUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'wilayah_id' => 'required|exists:wilayah,id',
            'lingkungan_id' => 'required|exists:lingkungan,id',
            'is_active' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $user->update($validated);

        return redirect()->route('admin.umat.index')->with('success', 'Data umat berhasil diperbarui');
    }

    public function umatDestroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.umat.index')->with('success', 'Data umat berhasil dihapus');
    }

    // Manage Bendahara
    public function bendaharaIndex()
    {
        $users = User::with(['wilayah', 'lingkungan'])
            ->where('role', 'bendahara')
            ->latest()
            ->paginate(20);
        
        return view('admin.bendahara.index', compact('users'));
    }

    public function bendaharaCreate()
    {
        $wilayahs = Wilayah::orderBy('nama')->get();
        $lingkungans = Lingkungan::with('wilayah')->orderBy('nama')->get();
        
        return view('admin.bendahara.create', compact('wilayahs', 'lingkungans'));
    }

    public function bendaharaStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'wilayah_id' => 'required|exists:wilayah,id',
            'lingkungan_id' => 'required|exists:lingkungan,id',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['role'] = 'bendahara';
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        User::create($validated);

        return redirect()->route('admin.bendahara.index')->with('success', 'Data bendahara berhasil ditambahkan');
    }

    public function bendaharaEdit($id)
    {
        $user = User::findOrFail($id);
        $wilayahs = Wilayah::orderBy('nama')->get();
        $lingkungans = Lingkungan::with('wilayah')->orderBy('nama')->get();
        
        return view('admin.bendahara.edit', compact('user', 'wilayahs', 'lingkungans'));
    }

    public function bendaharaUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'wilayah_id' => 'required|exists:wilayah,id',
            'lingkungan_id' => 'required|exists:lingkungan,id',
            'is_active' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $user->update($validated);

        return redirect()->route('admin.bendahara.index')->with('success', 'Data bendahara berhasil diperbarui');
    }

    public function bendaharaDestroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.bendahara.index')->with('success', 'Data bendahara berhasil dihapus');
    }
}
