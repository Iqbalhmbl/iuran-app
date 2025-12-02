@extends('layouts.backend')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="page-header">
    <div class="page-block">
        <div class="page-header-title">
            <h5 class="mb-0 font-medium">Detail Pembayaran</h5>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <!-- Payment Details -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Informasi Pembayaran</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama Umat</th>
                        <td>{{ $payment->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Wilayah</th>
                        <td>{{ $payment->user->wilayah->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Lingkungan</th>
                        <td>{{ $payment->user->lingkungan->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Iuran</th>
                        <td>{{ $payment->due->name }}</td>
                    </tr>
                    <tr>
                        <th>Periode</th>
                        <td>{{ \Carbon\Carbon::create()->month($payment->periode_month)->format('F') }} {{ $payment->periode_year }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Tanggal Submit</th>
                        <td>{{ $payment->submitted_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($payment->status === 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($payment->status === 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @if($payment->status !== 'pending')
                        <tr>
                            <th>Verifikasi Oleh</th>
                            <td>{{ $payment->verifier->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Verifikasi</th>
                            <td>{{ $payment->verified_at ? $payment->verified_at->format('d/m/Y H:i') : '-' }}</td>
                        </tr>
                    @endif
                    @if($payment->status === 'rejected' && $payment->note)
                        <tr>
                            <th>Alasan Penolakan</th>
                            <td><span class="badge bg-danger">{{ $payment->note }}</span></td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Verification Actions -->
        @if($payment->status === 'pending')
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Aksi Verifikasi</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <form action="{{ route('bendahara.verification.approve', $payment->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-check-circle me-1"></i> Setujui Pembayaran
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="fas fa-times-circle me-1"></i> Tolak Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('bendahara.verification.reject', $payment->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Tolak Pembayaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                <select name="rejection_reason" class="form-select" required>
                                    <option value="">Pilih Alasan</option>
                                    @foreach($rejection_reasons as $reason)
                                        <option value="{{ $reason }}">{{ $reason }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Pastikan Anda telah memeriksa bukti transfer dengan teliti sebelum menolak pembayaran.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <!-- Payment Proof -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Bukti Transfer</h5>
            </div>
            <div class="card-body text-center">
                @if($payment->file_id)
                    @php
                        $extension = pathinfo($payment->file_id, PATHINFO_EXTENSION);
                    @endphp
                    
                    @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']))
                        <img src="{{ Storage::url($payment->file_id) }}" alt="Bukti Transfer" class="img-fluid rounded mb-3" style="max-height: 500px;">
                        <a href="{{ Storage::url($payment->file_id) }}" target="_blank" class="btn btn-primary btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i> Buka di Tab Baru
                        </a>
                    @elseif(strtolower($extension) === 'pdf')
                        <div class="mb-3">
                            <i class="fas fa-file-pdf fa-5x text-danger"></i>
                            <p class="mt-2">File PDF</p>
                        </div>
                        <a href="{{ Storage::url($payment->file_id) }}" target="_blank" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i> Lihat PDF
                        </a>
                    @else
                        <p class="text-muted">Format file tidak didukung untuk preview</p>
                        <a href="{{ Storage::url($payment->file_id) }}" target="_blank" class="btn btn-primary btn-sm">
                            <i class="fas fa-download me-1"></i> Download File
                        </a>
                    @endif
                @else
                    <p class="text-muted">Tidak ada bukti transfer</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('bendahara.verification.list') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>
@endsection
