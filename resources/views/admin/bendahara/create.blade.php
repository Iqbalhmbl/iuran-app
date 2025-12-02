@extends('layouts.backend')

@section('title', 'Tambah Data bendahara')

@section('content')
<div class="page-header">
    <div class="page-block">
        <div class="page-header-title">
            <h5 class="mb-0 font-medium">Tambah Data bendahara</h5>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.bendahara.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon <span class="text-danger">*</span></label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Wilayah <span class="text-danger">*</span></label>
                <select name="wilayah_id" id="wilayah_id" class="form-select @error('wilayah_id') is-invalid @enderror" required>
                    <option value="">Pilih Wilayah</option>
                    @foreach($wilayahs as $wilayah)
                        <option value="{{ $wilayah->id }}" {{ old('wilayah_id') == $wilayah->id ? 'selected' : '' }}>
                            {{ $wilayah->nama }}
                        </option>
                    @endforeach
                </select>
                @error('wilayah_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lingkungan <span class="text-danger">*</span></label>
                <select name="lingkungan_id" id="lingkungan_id" class="form-select @error('lingkungan_id') is-invalid @enderror" required>
                    <option value="">Pilih Lingkungan</option>
                    @foreach($lingkungans as $lingkungan)
                        <option value="{{ $lingkungan->id }}" data-wilayah="{{ $lingkungan->wilayah_id }}" {{ old('lingkungan_id') == $lingkungan->id ? 'selected' : '' }}>
                            {{ $lingkungan->nama }} ({{ $lingkungan->wilayah->nama ?? '' }})
                        </option>
                    @endforeach
                </select>
                @error('lingkungan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Aktif</label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.bendahara.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Filter lingkungan based on wilayah selection
document.getElementById('wilayah_id').addEventListener('change', function() {
    const wilayahId = this.value;
    const lingkunganSelect = document.getElementById('lingkungan_id');
    const options = lingkunganSelect.querySelectorAll('option');
    
    options.forEach(option => {
        if (option.value === '') {
            option.style.display = 'block';
            return;
        }
        
        const optionWilayah = option.getAttribute('data-wilayah');
        if (wilayahId === '' || optionWilayah === wilayahId) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
    
    lingkunganSelect.value = '';
});
</script>
@endpush
@endsection
