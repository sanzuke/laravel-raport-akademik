@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Master Data - Siswa</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">+ Tambah Siswa</a>

  <table class="table table-bordered">
    <thead>
      <tr><th>No</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Semester</th><th>Tahun</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @foreach($students as $i => $s)
      <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->name }}</td>
        <td>{{ $s->kelas }}</td>
        <td>{{ $s->semester }}</td>
        <td>{{ $s->tahun_ajaran }}</td>
        <td>
            <a href="{{ route('students.edit', $s->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <a href="{{ route('students.rekap', $s->id) }}" class="btn btn-sm btn-info">Lihat Raport</a>
            <form action="{{ route('students.destroy', $s->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Hapus siswa ini?')" class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
