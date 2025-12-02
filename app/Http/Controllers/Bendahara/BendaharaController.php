<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BendaharaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:bendahara']);
    }

    public function dashboard()
    {
        $bendahara = auth()->user();
        
        // Get stats filtered by bendahara's lingkungan
        $stats = [
            'pending_count' => Payment::whereHas('user', function($q) use ($bendahara) {
                $q->where('lingkungan_id', $bendahara->lingkungan_id);
            })->where('status', 'pending')->count(),
            
            'approved_this_month' => Payment::whereHas('user', function($q) use ($bendahara) {
                $q->where('lingkungan_id', $bendahara->lingkungan_id);
            })
            ->where('status', 'approved')
            ->whereMonth('verified_at', date('m'))
            ->whereYear('verified_at', date('Y'))
            ->count(),
            
            'rejected_this_month' => Payment::whereHas('user', function($q) use ($bendahara) {
                $q->where('lingkungan_id', $bendahara->lingkungan_id);
            })
            ->where('status', 'rejected')
            ->whereMonth('verified_at', date('m'))
            ->whereYear('verified_at', date('Y'))
            ->count(),
            
            'total_revenue_this_month' => Payment::whereHas('user', function($q) use ($bendahara) {
                $q->where('lingkungan_id', $bendahara->lingkungan_id);
            })
            ->where('status', 'approved')
            ->whereMonth('verified_at', date('m'))
            ->whereYear('verified_at', date('Y'))
            ->sum('amount'),
        ];

        // Recent payments from same lingkungan
        $recent_payments = Payment::with(['user', 'due'])
            ->whereHas('user', function($q) use ($bendahara) {
                $q->where('lingkungan_id', $bendahara->lingkungan_id);
            })
            ->latest('submitted_at')
            ->take(10)
            ->get();

        return view('bendahara.dashboard', compact('stats', 'recent_payments'));
    }

    public function verificationList(Request $request)
    {
        $bendahara = auth()->user();
        
        $query = Payment::with(['user.wilayah', 'user.lingkungan', 'due'])
            ->whereHas('user', function($q) use ($bendahara) {
                $q->where('lingkungan_id', $bendahara->lingkungan_id);
            });

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: show pending payments
            $query->where('status', 'pending');
        }

        // Filter by month
        if ($request->filled('month')) {
            $query->where('periode_month', $request->month);
        }

        // Filter by year
        if ($request->filled('year')) {
            $query->where('periode_year', $request->year);
        } else {
            $query->where('periode_year', date('Y'));
        }

        $payments = $query->latest('submitted_at')->paginate(20);

        return view('bendahara.verification-list', compact('payments'));
    }

    public function verificationDetail($id)
    {
        $bendahara = auth()->user();
        
        $payment = Payment::with(['user.wilayah', 'user.lingkungan', 'due', 'verifier'])
            ->whereHas('user', function($q) use ($bendahara) {
                $q->where('lingkungan_id', $bendahara->lingkungan_id);
            })
            ->findOrFail($id);

        $rejection_reasons = [
            'Bukti transfer tidak jelas',
            'Bukti transfer tidak menunjukkan transaksi yang relevan',
            'Dana belum masuk',
        ];

        return view('bendahara.verification-detail', compact('payment', 'rejection_reasons'));
    }

    public function approve($id)
    {
        $bendahara = auth()->user();
        
        $payment = Payment::whereHas('user', function($q) use ($bendahara) {
            $q->where('lingkungan_id', $bendahara->lingkungan_id);
        })->findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi');
        }

        $payment->update([
            'status' => 'approved',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'note' => null, // Clear any previous note
        ]);

        return redirect()->route('bendahara.verification.list')
            ->with('success', 'Pembayaran berhasil disetujui');
    }

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $bendahara = auth()->user();
        
        $payment = Payment::whereHas('user', function($q) use ($bendahara) {
            $q->where('lingkungan_id', $bendahara->lingkungan_id);
        })->findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi');
        }

        $payment->update([
            'status' => 'rejected',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'note' => $validated['rejection_reason'],
        ]);

        return redirect()->route('bendahara.verification.list')
            ->with('success', 'Pembayaran berhasil ditolak');
    }

    public function exportExcel(Request $request)
    {
        $bendahara = auth()->user();
        
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $payments = Payment::with(['user.wilayah', 'user.lingkungan', 'due'])
            ->whereHas('user', function($q) use ($bendahara) {
                $q->where('lingkungan_id', $bendahara->lingkungan_id);
            })
            ->where('status', 'approved')
            ->where('periode_month', $month)
            ->where('periode_year', $year)
            ->orderBy('verified_at')
            ->get();

        // Create CSV file
        $filename = "laporan_pembayaran_{$year}_{$month}.csv";
        $handle = fopen('php://temp', 'r+');
        
        // Add BOM for UTF-8
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Add headers
        fputcsv($handle, ['No', 'Nama', 'Wilayah', 'Lingkungan', 'Jenis Iuran', 'Jumlah', 'Tanggal Verifikasi']);

        // Add data
        $no = 1;
        foreach ($payments as $payment) {
            fputcsv($handle, [
                $no++,
                $payment->user->name,
                $payment->user->wilayah->nama ?? '-',
                $payment->user->lingkungan->nama ?? '-',
                $payment->due->name,
                number_format($payment->amount, 0, ',', '.'),
                $payment->verified_at ? $payment->verified_at->format('d/m/Y H:i') : '-',
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
