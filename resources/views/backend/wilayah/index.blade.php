@extends('layouts.backend')

@section('title','Data Wilayah')

@section('content')
  <div class="page-header">
    <div class="page-block">
      <div class="page-header-title">
        <h5 class="mb-0 font-medium">Data Wilayah</h5>
      </div>
    </div>
  </div>

  <div class="mb-4">
    <a href="{{ route('wilayah.create') }}" class="btn btn-primary">Create Wilayah</a>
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
              <th>Kode</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($data as $i => $w)
              <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $w->nama }}</td>
                <td>{{ $w->kode ?? '-' }}</td>
                <td>
                  <a href="{{ route('wilayah.show', $w->id) }}" class="btn btn-sm btn-info">View</a>
                  <a href="{{ route('wilayah.edit', $w->id) }}" class="btn btn-sm btn-warning">Edit</a>
                  <form action="{{ route('wilayah.destroy', $w->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this wilayah?')">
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
