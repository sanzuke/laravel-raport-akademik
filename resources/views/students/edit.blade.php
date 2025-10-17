@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Edit Siswa</h3>

  <form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="row">
      <div class="col-md-4 mb-3"><label>NIS</label><input type="text" name="nis" class="form-control" value="{{ $student->nis }}" required></div>
      <div class="col-md-8 mb-3"><label>Nama</label><input type="text" name="name" class="form-control" value="{{ $student->name }}" required></div>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3"><label>Kelas</label><input type="text" name="kelas" class="form-control" value="{{ $student->kelas }}"></div>
      <div class="col-md-4 mb-3"><label>Semester</label><input type="text" name="semester" class="form-control" value="{{ $student->semester }}"></div>
      <div class="col-md-4 mb-3"><label>Tahun Ajaran</label><input type="text" name="tahun_ajaran" class="form-control" value="{{ $student->tahun_ajaran }}"></div>
    </div>
    <button class="btn btn-success">Update</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
