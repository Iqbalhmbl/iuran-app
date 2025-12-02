@extends('layouts.backend')

@section('title','Data Lingkungan')

@section('content')
	<div class="page-header">
		<div class="page-block">
			<div class="page-header-title">
				<h5 class="mb-0 font-medium">Data Lingkungan</h5>
			</div>
		</div>
	</div>

	<div class="mb-4">
		<a href="{{ route('lingkungan.create') }}" class="btn btn-primary">Create Lingkungan</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-striped w-full">
					<thead>
						<tr>
							<th>#</th>
							<th>Nama</th>
							<th>Wilayah</th>
							<th>Kode</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						@foreach($data as $i => $l)
							<tr>
								<td>{{ $i + 1 }}</td>
								<td>{{ $l->nama }}</td>
								<td>{{ $l->wilayah?->nama ?? '-' }}</td>
								<td>{{ $l->kode ?? '-' }}</td>
								<td>
									<a href="{{ route('lingkungan.show', $l->id) }}" class="btn btn-sm btn-info">View</a>
									<a href="{{ route('lingkungan.edit', $l->id) }}" class="btn btn-sm btn-warning">Edit</a>
									<form action="{{ route('lingkungan.destroy', $l->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this lingkungan?')">
										@csrf
										@method('DELETE')
										<button class="btn btn-sm btn-danger">Delete</button>
									</form>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>

@endsection
