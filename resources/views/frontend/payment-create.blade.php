@extends('layouts.frontend')

@section('title', 'Bayar Iuran')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Bayar Iuran</h2>
        <p class="text-gray-600">Upload bukti transfer pembayaran iuran Anda</p>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-3"></i>
                    <div>
                        <h3 class="text-sm font-medium text-red-800 mb-2">Terdapat kesalahan:</h3>
                        <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('umat.payment.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Jenis Iuran -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Iuran <span class="text-red-500">*</span>
                </label>
                <select name="dues_id" id="dues_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="">-- Pilih Jenis Iuran --</option>
                    @foreach($dues as $due)
                        <option value="{{ $due->id }}" data-amount="{{ $due->amount }}" {{ old('dues_id') == $due->id ? 'selected' : '' }}>
                            {{ $due->name }} - Rp {{ number_format($due->amount, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-sm text-gray-500">Pilih jenis iuran yang akan dibayarkan</p>
            </div>

            <!-- Periode -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Bulan <span class="text-red-500">*</span>
                    </label>
                    <select name="periode_month" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Bulan --</option>
                        @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $index => $month)
                            <option value="{{ $index + 1 }}" {{ old('periode_month', date('n')) == ($index + 1) ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tahun <span class="text-red-500">*</span>
                    </label>
                    <select name="periode_year" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">-- Pilih Tahun --</option>
                        @for($year = date('Y'); $year >= date('Y') - 2; $year--)
                            <option value="{{ $year }}" {{ old('periode_year', date('Y')) == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            <!-- Jumlah Bayar -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jumlah Bayar <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-gray-500">Rp</span>
                    <input type="number" name="amount" id="amount" value="{{ old('amount') }}" 
                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           placeholder="0" required min="0" step="1000">
                </div>
                <p class="mt-1 text-sm text-gray-500">Masukkan jumlah yang dibayarkan</p>
            </div>

            <!-- Upload Bukti Transfer -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Bukti Transfer <span class="text-red-500">*</span>
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition">
                    <div class="space-y-1 text-center">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                        <div class="flex text-sm text-gray-600">
                            <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                <span>Upload file</span>
                                <input id="file-upload" name="payment_proof" type="file" class="sr-only" accept="image/*,.pdf" required>
                            </label>
                            <p class="pl-1">atau drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, PDF hingga 5MB</p>
                        <div id="file-name" class="text-sm text-gray-700 font-medium mt-2"></div>
                    </div>
                </div>
            </div>

            <!-- Catatan -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan (Opsional)
                </label>
                <textarea name="note" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Tambahkan catatan jika diperlukan">{{ old('note') }}</textarea>
            </div>

            <!-- Info Rekening -->
            <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-sm font-semibold text-blue-900 mb-3 flex items-center">
                    <i class="fas fa-university mr-2"></i>
                    Informasi Rekening Tujuan
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-blue-700">Bank:</span>
                        <span class="font-semibold text-blue-900">BCA</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-blue-700">No. Rekening:</span>
                        <span class="font-semibold text-blue-900">1234567890</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-blue-700">Atas Nama:</span>
                        <span class="font-semibold text-blue-900">Bendahara Gereja</span>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <a href="{{ route('umat.dashboard') }}" class="px-6 py-3 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition">
                    <i class="fas fa-arrow-left mr-2"></i> Batal
                </a>
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition shadow-sm">
                    <i class="fas fa-paper-plane mr-2"></i> Submit Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Auto-fill amount when dues selected
    document.getElementById('dues_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const amount = selectedOption.getAttribute('data-amount');
        if (amount) {
            document.getElementById('amount').value = amount;
        }
    });

    // Show file name when selected
    document.getElementById('file-upload').addEventListener('change', function() {
        const fileName = this.files[0]?.name;
        if (fileName) {
            document.getElementById('file-name').textContent = '📎 ' + fileName;
        }
    });
</script>
@endpush
@endsection
