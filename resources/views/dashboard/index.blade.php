@extends('layouts.app')
@section('content')
<div class="container">
  <h2 class="mb-4">📊 Dashboard Raport Yayasan Zahra</h2>

  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h4>{{ $totalStudents }}</h4>
          <p class="text-muted">Siswa Terdaftar</p>
          <a href="{{ route('students.index') }}" class="btn btn-outline-primary btn-sm">Kelola</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h4>{{ $totalSubjects }}</h4>
          <p class="text-muted">Mata Pelajaran</p>
          <a href="{{ route('subjects.index') }}" class="btn btn-outline-primary btn-sm">Kelola</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h4>{{ $totalItems }}</h4>
          <p class="text-muted">Uraian / Komponen Nilai</p>
          <a href="{{ route('subjects.index') }}" class="btn btn-outline-primary btn-sm">Lihat</a>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h4>{{ $totalScores }}</h4>
          <p class="text-muted">Nilai Tersimpan</p>
          <a href="{{ route('scores.input') }}" class="btn btn-outline-success btn-sm">Input Nilai</a>
        </div>
      </div>
    </div>
  </div>

  <hr>

  <div class="row text-center">
    <div class="col-md-3 mb-3">
      <a href="{{ route('students.index') }}" class="btn btn-lg btn-primary w-100">👩‍🎓 Master Siswa</a>
    </div>
    <div class="col-md-3 mb-3">
      <a href="{{ route('subjects.index') }}" class="btn btn-lg btn-info w-100">📚 Master Pelajaran</a>
    </div>
    <div class="col-md-3 mb-3">
      <a href="{{ route('scores.input') }}" class="btn btn-lg btn-success w-100">🧮 Input Nilai</a>
    </div>
    <div class="col-md-3 mb-3">
      <a href="{{ route('students.index') }}" class="btn btn-lg btn-secondary w-100">📊 Lihat Raport</a>
    </div>
  </div>
</div>
@endsection
