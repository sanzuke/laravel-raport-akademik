@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Tambah User Baru</h3>

  <form action="{{ route('users.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Konfirmasi Password</label>
      <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Role</label>
      @foreach($roles as $role)
        <div>
          <input type="checkbox" name="roles[]" value="{{ $role }}"> {{ ucfirst($role) }}
        </div>
      @endforeach
    </div>

    <div class="mb-3">
      <label>Hubungkan ke Siswa (jika role Ortu)</label>
      <select name="student_id" class="form-control">
        <option value="">-- Pilih Siswa --</option>
        @foreach($students as $s)
          <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->kelas }})</option>
        @endforeach
      </select>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
