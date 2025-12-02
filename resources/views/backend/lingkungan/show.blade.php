@extends('layouts.backend')

@section('title','Lingkungan Detail')

@section('content')
	<div class="page-header">
		<div class="page-block">
			<div class="page-header-title">
				<h5 class="mb-0 font-medium">Lingkungan Detail</h5>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<dl class="row">
				<dt class="col-sm-3">Nama</dt>
				<dd class="col-sm-9">{{ $lingkungan->nama }}</dd>

				<dt class="col-sm-3">Wilayah</dt>
				<dd class="col-sm-9">{{ $lingkungan->wilayah?->nama ?? '-' }}</dd>

				<dt class="col-sm-3">Kode</dt>
				<dd class="col-sm-9">{{ $lingkungan->kode ?? '-' }}</dd>
			</dl>

			<a href="{{ route('lingkungan.edit', $lingkungan->id) }}" class="btn btn-warning">Edit</a>
			<a href="{{ route('lingkungan.index') }}" class="btn btn-secondary">Back</a>
		</div>
	</div>

@endsection
