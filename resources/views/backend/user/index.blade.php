@extends('layouts.backend')

@section('title','Data User')

@section('content')
  <div class="page-header">
    <div class="page-block">
      <div class="page-header-title">
        <h5 class="mb-0 font-medium">Data User</h5>
      </div>
    </div>
  </div>
  <div class="mb-4">
    <a href="{{ route('user.create') }}" class="btn btn-primary">Create User</a>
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
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Role</th>
              <th>Wilayah</th>
              <th>Lingkungan</th>
              <th>Active</th>
              <th>Created</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($data as $i => $user)
              <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->role?->name ?? $user->role }}</td>
                <td>{{ $user->wilayah?->nama ?? '-' }}</td>
                <td>{{ $user->lingkungan?->nama ?? '-' }}</td>
                <td>{{ $user->is_active ? 'Yes' : 'No' }}</td>
                <td>{{ $user->created_at ? $user->created_at->format('Y-m-d') : '-' }}</td>
                <td>
                  <a href="{{ route('user.show', $user->id) }}" class="btn btn-sm btn-info">View</a>
                  <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                  <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this user?')">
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