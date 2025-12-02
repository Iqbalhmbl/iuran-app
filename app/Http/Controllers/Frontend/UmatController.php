<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Due;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class UmatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $currentYear = date('Y');
        
        // Count unpaid bills (months without approved payment in current year)
        $paidMonths = Payment::where('user_id', $user->id)
            ->where('periode_year', $currentYear)
            ->where('status', 'approved')
            ->pluck('periode_month')
            ->toArray();
        
        $unpaidCount = 12 - count($paidMonths);
        
        // Count pending payments
        $pendingCount = Payment::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();
        
        // Count paid this year
        $paidCount = Payment::where('user_id', $user->id)
            ->where('periode_year', $currentYear)
            ->where('status', 'approved')
            ->count();
        
        // Get recent notifications (mock data - implement notification model later)
        $recentNotifications = collect([]);
        
        return view('frontend.dashboard', compact(
            'unpaidCount',
            'pendingCount',
            'paidCount',
            'recentNotifications'
        ));
    }

    public function notifications()
    {
        $user = Auth::user();
        
        // Mock notifications based on payment status
        $notifications = collect([]);
        
        // Get unpaid months for reminders
        $currentYear = date('Y');
        $currentMonth = date('n');
        $paidMonths = Payment::where('user_id', $user->id)
            ->where('periode_year', $currentYear)
            ->where('status', 'approved')
            ->pluck('periode_month')
            ->toArray();
        
        // Add reminders for unpaid months (only past and current month)
        for ($month = 1; $month <= $currentMonth; $month++) {
            if (!in_array($month, $paidMonths)) {
                $notifications->push((object)[
                    'id' => 'reminder_' . $month,
                    'type' => 'reminder',
                    'title' => 'Pengingat Pembayaran Iuran',
                    'message' => 'Anda memiliki tagihan iuran bulan ' . date('F Y', mktime(0, 0, 0, $month, 1, $currentYear)) . ' yang belum dibayar.',
                    'is_read' => false,
                    'created_at' => Carbon::create($currentYear, $month, 1),
                    'payment_id' => null,
                    'rejection_reason' => null,
                ]);
            }
        }
        
        // Add payment status notifications
        $recentPayments = Payment::where('user_id', $user->id)
            ->whereIn('status', ['approved', 'rejected'])
            ->orderBy('verified_at', 'desc')
            ->limit(10)
            ->get();
        
        foreach ($recentPayments as $payment) {
            if ($payment->status === 'approved') {
                $notifications->push((object)[
                    'id' => 'payment_' . $payment->id,
                    'type' => 'approved',
                    'title' => 'Pembayaran Disetujui',
                    'message' => 'Pembayaran iuran ' . date('F Y', mktime(0, 0, 0, $payment->periode_month, 1, $payment->periode_year)) . ' telah diverifikasi dan disetujui oleh bendahara.',
                    'is_read' => false,
                    'created_at' => $payment->verified_at,
                    'payment_id' => $payment->id,
                    'rejection_reason' => null,
                ]);
            } elseif ($payment->status === 'rejected') {
                $notifications->push((object)[
                    'id' => 'payment_' . $payment->id,
                    'type' => 'rejected',
                    'title' => 'Pembayaran Ditolak',
                    'message' => 'Pembayaran iuran ' . date('F Y', mktime(0, 0, 0, $payment->periode_month, 1, $payment->periode_year)) . ' ditolak oleh bendahara. Silakan cek alasan penolakan.',
                    'is_read' => false,
                    'created_at' => $payment->verified_at,
                    'payment_id' => $payment->id,
                    'rejection_reason' => $payment->note,
                ]);
            }
        }
        
        // Sort by date
        $notifications = $notifications->sortByDesc('created_at');
        
        return view('frontend.notifications', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        // Mock implementation - in real app, update notification read status
        return back()->with('success', 'Notifikasi ditandai telah dibaca');
    }

    public function markAllNotificationsRead()
    {
        // Mock implementation - in real app, update all notifications
        return back()->with('success', 'Semua notifikasi ditandai telah dibaca');
    }

    public function createPayment()
    {
        $dues = Due::where('active', true)->get();
        return view('frontend.payment-create', compact('dues'));
    }

    public function storePayment(Request $request)
    {
        $validated = $request->validate([
            'dues_id' => 'required|exists:dues,id',
            'periode_month' => 'required|integer|min:1|max:12',
            'periode_year' => 'required|integer|min:' . (date('Y') - 2) . '|max:' . date('Y'),
            'amount' => 'required|numeric|min:0',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'note' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        // Check if payment already exists for this period
        $existingPayment = Payment::where('user_id', $user->id)
            ->where('dues_id', $validated['dues_id'])
            ->where('periode_month', $validated['periode_month'])
            ->where('periode_year', $validated['periode_year'])
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingPayment) {
            return back()->withErrors(['error' => 'Pembayaran untuk periode ini sudah ada dan sedang menunggu verifikasi atau sudah disetujui.'])->withInput();
        }

        // Store file
        $filePath = null;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $fileName = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('payment_proofs', $fileName, 'public');
        }

        // Create payment record
        $payment = Payment::create([
            'user_id' => $user->id,
            'dues_id' => $validated['dues_id'],
            'periode_month' => $validated['periode_month'],
            'periode_year' => $validated['periode_year'],
            'amount' => $validated['amount'],
            'file_id' => $filePath, // Store path temporarily
            'status' => 'pending',
            'note' => $validated['note'],
            'submitted_at' => now(),
        ]);

        return redirect()->route('umat.payment.history')
            ->with('info', 'Pembayaran berhasil disubmit. Menunggu verifikasi dari bendahara.');
    }

    public function paymentHistory(Request $request)
    {
        $user = Auth::user();
        $query = Payment::where('user_id', $user->id)
            ->where('periode_year', '>=', date('Y') - 1) // Last 1 year
            ->with('due');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by year
        if ($request->has('year') && $request->year) {
            $query->where('periode_year', $request->year);
        }

        $payments = $query->orderBy('periode_year', 'desc')
            ->orderBy('periode_month', 'desc')
            ->paginate(15);

        return view('frontend.payment-history', compact('payments'));
    }

    public function downloadReceipt($id)
    {
        $payment = Payment::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();

        // Generate simple receipt (in real app, use PDF library)
        $content = "KUITANSI PEMBAYARAN\n\n";
        $content .= "Nama: " . Auth::user()->name . "\n";
        $content .= "Periode: " . date('F Y', mktime(0, 0, 0, $payment->periode_month, 1, $payment->periode_year)) . "\n";
        $content .= "Jenis Iuran: " . $payment->due->name . "\n";
        $content .= "Jumlah: Rp " . number_format($payment->amount, 0, ',', '.') . "\n";
        $content .= "Tanggal Verifikasi: " . $payment->verified_at->format('d F Y') . "\n";
        $content .= "\nDiterima oleh: " . ($payment->verifier->name ?? 'Bendahara') . "\n";

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="kuitansi_' . $payment->id . '.txt"');
    }
}
