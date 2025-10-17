@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Tambah Mata Pelajaran</h3>

  <form action="{{ route('subjects.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Nama Mata Pelajaran</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Kelompok / Kategori</label>
      <input type="text" name="group" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
