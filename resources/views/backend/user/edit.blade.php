@extends('layouts.backend')

@section('title','Edit User')

@section('content')
  <div class="page-header">
    <div class="page-block">
      <div class="page-header-title">
        <h5 class="mb-0 font-medium">Edit User</h5>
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

      <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
        </div>
        <div class="mb-3">
          <label class="form-label">Role</label>
          <select name="role" class="form-control" required>
            <option value="">-- Select role --</option>
            @foreach($roles as $r)
              <option value="{{ $r->name }}" {{ old('role', $user->role) == $r->name ? 'selected' : '' }}>{{ $r->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Wilayah</label>
          <select name="wilayah_id" class="form-control">
            <option value="">-</option>
            @foreach($wilayahs as $w)
              <option value="{{ $w->id }}" {{ old('wilayah_id', $user->wilayah_id) == $w->id ? 'selected' : '' }}>{{ $w->nama ?? $w->name ?? $w->id }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Lingkungan</label>
          <select name="lingkungan_id" class="form-control">
            <option value="">-</option>
            @foreach($lingkungans as $l)
              <option value="{{ $l->id }}" {{ old('lingkungan_id', $user->lingkungan_id) == $l->id ? 'selected' : '' }}>{{ $l->nama ?? $l->name ?? $l->id }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Password (leave blank to keep current)</label>
          <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="password_confirmation" class="form-control">
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
          <label class="form-check-label" for="is_active">Active</label>
        </div>
        <button class="btn btn-primary">Update</button>
      </form>
    </div>
  </div>

@endsection
