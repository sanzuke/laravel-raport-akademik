@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Edit Mata Pelajaran</h3>

  <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
      <label>Nama Mata Pelajaran</label>
      <input type="text" name="name" class="form-control" value="{{ $subject->name }}" required>
    </div>
    <div class="mb-3">
      <label>Kelompok / Kategori</label>
      <input type="text" name="group" class="form-control" value="{{ $subject->group }}">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
