@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Tambah Siswa</h3>

  <form action="{{ route('students.store') }}" method="POST">
    @csrf
    <div class="row">
      <div class="col-md-4 mb-3"><label>NIS</label><input type="text" name="nis" class="form-control" required></div>
      <div class="col-md-8 mb-3"><label>Nama</label><input type="text" name="name" class="form-control" required></div>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3"><label>Kelas</label><input type="text" name="kelas" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Semester</label><input type="text" name="semester" class="form-control"></div>
      <div class="col-md-4 mb-3"><label>Tahun Ajaran</label><input type="text" name="tahun_ajaran" class="form-control"></div>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
