@extends('layouts.frontend')

@section('title', 'Dashboard Umat')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p class="text-gray-600">Kelola pembayaran iuran Anda dengan mudah</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Unpaid Bills -->
        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Tagihan Belum Bayar</p>
                    <p class="text-3xl font-bold mt-2">{{ $unpaidCount ?? 0 }}</p>
                </div>
                <div class="bg-white bg-opacity-30 rounded-full p-4">
                    <i class="fas fa-exclamation-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Pending Verification -->
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Menunggu Verifikasi</p>
                    <p class="text-3xl font-bold mt-2">{{ $pendingCount ?? 0 }}</p>
                </div>
                <div class="bg-white bg-opacity-30 rounded-full p-4">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Paid This Year -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Lunas Tahun Ini</p>
                    <p class="text-3xl font-bold mt-2">{{ $paidCount ?? 0 }}</p>
                </div>
                <div class="bg-white bg-opacity-30 rounded-full p-4">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Notifications -->
    @if(isset($recentNotifications) && $recentNotifications->count() > 0)
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Notifikasi Terbaru</h3>
            <a href="{{ route('umat.notifications') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="space-y-3">
            @foreach($recentNotifications->take(3) as $notif)
            <div class="flex items-start space-x-3 p-3 rounded-lg {{ $notif->is_read ? 'bg-gray-50' : 'bg-blue-50' }}">
                <div class="flex-shrink-0">
                    @if($notif->type === 'reminder')
                        <i class="fas fa-bell text-yellow-500"></i>
                    @elseif($notif->type === 'approved')
                        <i class="fas fa-check-circle text-green-500"></i>
                    @elseif($notif->type === 'rejected')
                        <i class="fas fa-times-circle text-red-500"></i>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">{{ $notif->title }}</p>
                    <p class="text-sm text-gray-600">{{ $notif->message }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="{{ route('umat.payment.create') }}" class="flex items-center p-4 border-2 border-blue-200 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition">
                <div class="bg-blue-100 rounded-full p-3 mr-4">
                    <i class="fas fa-money-bill text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900">Bayar Iuran</h4>
                    <p class="text-sm text-gray-600">Upload bukti transfer</p>
                </div>
            </a>
            
            <a href="{{ route('umat.payment.history') }}" class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-gray-400 hover:bg-gray-50 transition">
                <div class="bg-gray-100 rounded-full p-3 mr-4">
                    <i class="fas fa-history text-gray-600 text-xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900">Riwayat Pembayaran</h4>
                    <p class="text-sm text-gray-600">Lihat riwayat 1 tahun</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
