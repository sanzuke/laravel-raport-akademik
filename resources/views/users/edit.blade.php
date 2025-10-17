@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Edit User: {{ $user->name }}</h3>

  <form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
    </div>
    <div class="mb-3">
      <label>Password Baru (kosongkan jika tidak diubah)</label>
      <input type="password" name="password" class="form-control">
    </div>
    <div class="mb-3">
      <label>Role</label>
      @foreach($roles as $role)
        <div>
          <input type="checkbox" name="roles[]" value="{{ $role }}" {{ in_array($role, $userRoles) ? 'checked' : '' }}>
          {{ ucfirst($role) }}
        </div>
      @endforeach
    </div>
    <div class="mb-3">
      <label>Hubungkan ke Siswa (jika role Ortu)</label>
      <select name="student_id" class="form-control">
        <option value="">-- Pilih Siswa --</option>
        @foreach($students as $s)
          <option value="{{ $s->id }}" {{ $user->student_id == $s->id ? 'selected' : '' }}>
            {{ $s->name }} ({{ $s->kelas }})
          </option>
        @endforeach
      </select>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
