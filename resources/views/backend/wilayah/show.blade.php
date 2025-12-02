@extends('layouts.backend')

@section('title','Wilayah Detail')

@section('content')
  <div class="page-header">
    <div class="page-block">
      <div class="page-header-title">
        <h5 class="mb-0 font-medium">Wilayah Detail</h5>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <dl class="row">
        <dt class="col-sm-3">Nama</dt>
        <dd class="col-sm-9">{{ $wilayah->nama }}</dd>

        <dt class="col-sm-3">Kode</dt>
        <dd class="col-sm-9">{{ $wilayah->kode ?? '-' }}</dd>
      </dl>

      <a href="{{ route('wilayah.edit', $wilayah->id) }}" class="btn btn-warning">Edit</a>
      <a href="{{ route('wilayah.index') }}" class="btn btn-secondary">Back</a>
    </div>
  </div>

@endsection
