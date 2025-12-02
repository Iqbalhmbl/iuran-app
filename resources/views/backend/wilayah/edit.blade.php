@extends('layouts.backend')

@section('title','Edit Wilayah')

@section('content')
  <div class="page-header">
    <div class="page-block">
      <div class="page-header-title">
        <h5 class="mb-0 font-medium">Edit Wilayah</h5>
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

      <form action="{{ route('wilayah.update', $wilayah->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama', $wilayah->nama) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Kode</label>
          <input type="text" name="kode" class="form-control" value="{{ old('kode', $wilayah->kode) }}">
        </div>
        <button class="btn btn-primary">Update</button>
      </form>
    </div>
  </div>

@endsection
