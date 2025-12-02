@extends('layouts.backend')

@section('title','Create Lingkungan')

@section('content')
	<div class="page-header">
		<div class="page-block">
			<div class="page-header-title">
				<h5 class="mb-0 font-medium">Create Lingkungan</h5>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul>
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			<form action="{{ route('lingkungan.store') }}" method="POST">
				@csrf
				<div class="mb-3">
					<label class="form-label">Wilayah</label>
					<select name="wilayah_id" class="form-control" required>
						<option value="">-- Select Wilayah --</option>
						@foreach($wilayahs as $w)
							<option value="{{ $w->id }}" {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>{{ $w->nama ?? $w->kode ?? $w->id }}</option>
						@endforeach
					</select>
				</div>
				<div class="mb-3">
					<label class="form-label">Nama</label>
					<input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
				</div>
				<div class="mb-3">
					<label class="form-label">Kode</label>
					<input type="text" name="kode" class="form-control" value="{{ old('kode') }}">
				</div>
				<button class="btn btn-primary">Create</button>
			</form>
		</div>
	</div>

@endsection
