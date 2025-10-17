@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Master Data - Mata Pelajaran</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <a href="{{ route('subjects.create') }}" class="btn btn-primary mb-3">+ Tambah Mata Pelajaran</a>

  <table class="table table-bordered">
    <thead>
      <tr><th>No</th><th>Nama</th><th>Kelompok</th><th>Jumlah Uraian</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @foreach($subjects as $i=>$s)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $s->name }}</td>
          <td>{{ $s->group ?? '-' }}</td>
          <td>{{ $s->items->count() }}</td>
          <td>
            <a href="{{ route('subjects.show', $s->id) }}" class="btn btn-sm btn-info">Lihat Uraian</a>
            <a href="{{ route('subjects.edit', $s->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('subjects.destroy', $s->id) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button type="submit" onclick="return confirm('Hapus data ini?')" class="btn btn-sm btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
