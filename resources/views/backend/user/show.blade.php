@extends('layouts.backend')

@section('title','User Detail')

@section('content')
  <div class="page-header">
    <div class="page-block">
      <div class="page-header-title">
        <h5 class="mb-0 font-medium">User Detail</h5>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <dl class="row">
        <dt class="col-sm-3">Name</dt>
        <dd class="col-sm-9">{{ $user->name }}</dd>

        <dt class="col-sm-3">Email</dt>
        <dd class="col-sm-9">{{ $user->email }}</dd>

        <dt class="col-sm-3">Phone</dt>
        <dd class="col-sm-9">{{ $user->phone }}</dd>

        <dt class="col-sm-3">Role</dt>
        <dd class="col-sm-9">{{ $user->role?->name ?? $user->role }}</dd>

        <dt class="col-sm-3">Wilayah</dt>
        <dd class="col-sm-9">{{ $user->wilayah?->nama ?? '-' }}</dd>

        <dt class="col-sm-3">Lingkungan</dt>
        <dd class="col-sm-9">{{ $user->lingkungan?->nama ?? '-' }}</dd>

        <dt class="col-sm-3">Active</dt>
        <dd class="col-sm-9">{{ $user->is_active ? 'Yes' : 'No' }}</dd>
      </dl>

      <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning">Edit</a>
      <a href="{{ route('user.index') }}" class="btn btn-secondary">Back</a>
    </div>
  </div>

@endsection
