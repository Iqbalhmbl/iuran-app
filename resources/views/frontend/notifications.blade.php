@extends('layouts.frontend')

@section('title', 'Notifikasi')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">Notifikasi</h2>
            @if(isset($notifications) && $notifications->where('is_read', false)->count() > 0)
            <form action="{{ route('umat.notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    <i class="fas fa-check-double mr-1"></i> Tandai Semua Dibaca
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Notifications List -->
    <div class="bg-white rounded-lg shadow-sm">
        @if(isset($notifications) && $notifications->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($notifications as $notif)
                <div class="p-6 {{ $notif->is_read ? 'bg-white' : 'bg-blue-50' }} hover:bg-gray-50 transition">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0">
                            @if($notif->type === 'reminder')
                                <div class="bg-yellow-100 rounded-full p-3">
                                    <i class="fas fa-bell text-yellow-600 text-lg"></i>
                                </div>
                            @elseif($notif->type === 'approved')
                                <div class="bg-green-100 rounded-full p-3">
                                    <i class="fas fa-check-circle text-green-600 text-lg"></i>
                                </div>
                            @elseif($notif->type === 'rejected')
                                <div class="bg-red-100 rounded-full p-3">
                                    <i class="fas fa-times-circle text-red-600 text-lg"></i>
                                </div>
                            @else
                                <div class="bg-blue-100 rounded-full p-3">
                                    <i class="fas fa-info-circle text-blue-600 text-lg"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-base font-semibold text-gray-900">{{ $notif->title }}</h3>
                                @if(!$notif->is_read)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        Baru
                                    </span>
                                @endif
                            </div>
                            
                            <p class="text-sm text-gray-700 mb-2">{{ $notif->message }}</p>
                            
                            @if($notif->rejection_reason)
                            <div class="mt-3 bg-red-50 border border-red-200 rounded-lg p-3">
                                <p class="text-sm font-medium text-red-800 mb-1">Alasan Penolakan:</p>
                                <p class="text-sm text-red-700">{{ $notif->rejection_reason }}</p>
                            </div>
                            @endif
                            
                            @if($notif->payment_id)
                            <div class="mt-3">
                                <a href="{{ route('umat.payment.history') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                    Lihat Detail Pembayaran <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            @endif
                            
                            <div class="flex items-center justify-between mt-3">
                                <p class="text-xs text-gray-500">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $notif->created_at->diffForHumans() }}
                                </p>
                                
                                @if(!$notif->is_read)
                                <form action="{{ route('umat.notifications.mark-read', $notif->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs text-blue-600 hover:text-blue-700 font-medium">
                                        Tandai Dibaca
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            @if(method_exists($notifications, 'links'))
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $notifications->links() }}
            </div>
            @endif
        @else
            <div class="p-12 text-center">
                <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bell-slash text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Notifikasi</h3>
                <p class="text-gray-600">Anda belum memiliki notifikasi apapun</p>
            </div>
        @endif
    </div>
</div>
@endsection
