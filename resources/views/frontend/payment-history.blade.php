@extends('layouts.frontend')

@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Riwayat Pembayaran</h2>
                <p class="text-gray-600">Riwayat pembayaran 1 tahun terakhir</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Periode:</p>
                <p class="text-lg font-semibold text-gray-900">{{ date('Y') }} - {{ date('Y', strtotime('-1 year')) }}</p>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4">
        <form action="{{ route('umat.payment.history') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                <select name="year" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Tahun</option>
                    @for($year = date('Y'); $year >= date('Y') - 2; $year--)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                <i class="fas fa-filter mr-2"></i> Filter
            </button>
            @if(request()->has('status') || request()->has('year'))
            <a href="{{ route('umat.payment.history') }}" class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition">
                <i class="fas fa-times mr-2"></i> Reset
            </a>
            @endif
        </form>
    </div>

    <!-- Payment History Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        @if(isset($payments) && $payments->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Iuran</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Submit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ date('F Y', mktime(0, 0, 0, $payment->periode_month, 1, $payment->periode_year)) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $payment->due->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $payment->submitted_at ? $payment->submitted_at->format('d M Y H:i') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($payment->status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i> Menunggu Verifikasi
                                    </span>
                                @elseif($payment->status === 'approved')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i> Disetujui
                                    </span>
                                @elseif($payment->status === 'rejected')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i> Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($payment->status === 'approved')
                                    <a href="{{ route('umat.payment.receipt', $payment->id) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium transition">
                                        <i class="fas fa-download mr-1"></i> Kuitansi
                                    </a>
                                @elseif($payment->status === 'rejected')
                                    <button onclick="showRejectionReason('{{ $payment->note }}')" class="inline-flex items-center px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-xs font-medium transition">
                                        <i class="fas fa-info-circle mr-1"></i> Lihat Alasan
                                    </button>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden divide-y divide-gray-200">
                @foreach($payments as $payment)
                <div class="p-4">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $payment->due->name ?? '-' }}</p>
                            <p class="text-xs text-gray-600">{{ date('F Y', mktime(0, 0, 0, $payment->periode_month, 1, $payment->periode_year)) }}</p>
                        </div>
                        @if($payment->status === 'pending')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i> Pending
                            </span>
                        @elseif($payment->status === 'approved')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i> Approved
                            </span>
                        @elseif($payment->status === 'rejected')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i> Rejected
                            </span>
                        @endif
                    </div>
                    
                    <div class="space-y-2 mb-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Jumlah:</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Submit:</span>
                            <span class="text-gray-900">{{ $payment->submitted_at ? $payment->submitted_at->format('d M Y') : '-' }}</span>
                        </div>
                    </div>
                    
                    @if($payment->status === 'approved')
                        <a href="{{ route('umat.payment.receipt', $payment->id) }}" target="_blank" class="block w-full text-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
                            <i class="fas fa-download mr-1"></i> Download Kuitansi
                        </a>
                    @elseif($payment->status === 'rejected')
                        <button onclick="showRejectionReason('{{ $payment->note }}')" class="block w-full text-center px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm font-medium transition">
                            <i class="fas fa-info-circle mr-1"></i> Lihat Alasan Penolakan
                        </button>
                    @endif
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if(method_exists($payments, 'links'))
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $payments->links() }}
            </div>
            @endif
        @else
            <div class="p-12 text-center">
                <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-receipt text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Riwayat Pembayaran</h3>
                <p class="text-gray-600 mb-4">Belum ada pembayaran yang tercatat</p>
                <a href="{{ route('umat.payment.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                    <i class="fas fa-plus mr-2"></i> Bayar Iuran Sekarang
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Rejection Reason Modal -->
<div id="rejection-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Alasan Penolakan</h3>
            <button onclick="closeRejectionModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <p id="rejection-text" class="text-sm text-red-800"></p>
        </div>
        <div class="mt-6 flex justify-end">
            <button onclick="closeRejectionModal()" class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition">
                Tutup
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showRejectionReason(reason) {
        document.getElementById('rejection-text').textContent = reason || 'Tidak ada keterangan';
        document.getElementById('rejection-modal').classList.remove('hidden');
    }

    function closeRejectionModal() {
        document.getElementById('rejection-modal').classList.add('hidden');
    }

    // Close modal on outside click
    document.getElementById('rejection-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectionModal();
        }
    });
</script>
@endpush
@endsection
