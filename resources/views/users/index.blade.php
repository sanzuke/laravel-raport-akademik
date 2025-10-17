@extends('layouts.app')
@section('content')
<div class="container">
  <h3>👥 Manajemen Pengguna</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">+ Tambah User</a>

  <table class="table table-bordered table-striped">
    <thead>
      <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @foreach($users as $i=>$user)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>
            @foreach($user->roles as $r)
              <span class="badge bg-info text-dark">{{ $r->name }}</span>
            @endforeach
          </td>
          <td>
            <a href="{{ route('users.edit',$user->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('users.destroy',$user->id) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button onclick="return confirm('Hapus user ini?')" class="btn btn-sm btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
