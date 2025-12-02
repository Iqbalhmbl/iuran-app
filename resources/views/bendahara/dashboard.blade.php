@extends('layouts.backend')

@section('title', 'Dashboard Bendahara')

@section('content')
<div class="page-header">
    <div class="page-block">
        <div class="page-header-title">
            <h5 class="mb-0 font-medium">Dashboard Bendahara - {{ auth()->user()->lingkungan->nama ?? '' }}</h5>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-clock fa-3x opacity-75"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0">Pending</h6>
                        <h3 class="mb-0">{{ number_format($stats['pending_count']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle fa-3x opacity-75"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0">Disetujui Bulan Ini</h6>
                        <h3 class="mb-0">{{ number_format($stats['approved_this_month']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-times-circle fa-3x opacity-75"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0">Ditolak Bulan Ini</h6>
                        <h3 class="mb-0">{{ number_format($stats['rejected_this_month']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-money-bill-wave fa-3x opacity-75"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0">Pendapatan Bulan Ini</h6>
                        <h3 class="mb-0">Rp {{ number_format($stats['total_revenue_this_month'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Aksi Cepat</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('bendahara.verification.list') }}" class="btn btn-primary">
                        <i class="fas fa-list me-1"></i> Lihat Daftar Verifikasi
                    </a>
                    <a href="{{ route('bendahara.export.excel', ['month' => date('m'), 'year' => date('Y')]) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Export Excel Bulan Ini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Payments Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Pembayaran Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Umat</th>
                                <th>Jenis Iuran</th>
                                <th>Periode</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_payments as $payment)
                            <tr>
                                <td>{{ $payment->submitted_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $payment->user->name }}</td>
                                <td>{{ $payment->due->name }}</td>
                                <td>{{ \Carbon\Carbon::create()->month($payment->periode_month)->format('F') }} {{ $payment->periode_year }}</td>
                                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($payment->status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($payment->status === 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->status === 'pending')
                                        <a href="{{ route('bendahara.verification.detail', $payment->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Verifikasi
                                        </a>
                                    @else
                                        <a href="{{ route('bendahara.verification.detail', $payment->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada pembayaran</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
