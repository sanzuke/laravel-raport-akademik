@extends('layouts.app')

@section('content')
<div class="container">
  <h3 class="mb-3">📘 Master Data Aspek Penilaian</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="mb-3">
    <a href="{{ route('subject-aspects.create') }}" class="btn btn-primary">+ Tambah Aspek</a>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">← Kembali ke Mata Pelajaran</a>
  </div>

  <table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
      <tr>
        <th width="5%">#</th>
        <th>Mata Pelajaran</th>
        <th>Aspek Penilaian</th>
        <th>Deskripsi</th>
        <th width="20%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($aspects as $i => $aspect)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $aspect->subject->name ?? '-' }}</td>
          <td><strong>{{ $aspect->name }}</strong></td>
          <td>{{ $aspect->description ?? '-' }}</td>
          <td>
            <a href="{{ route('subject-aspects.edit', $aspect->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('subject-aspects.destroy', $aspect->id) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button type="submit" onclick="return confirm('Yakin hapus aspek ini?')" class="btn btn-sm btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center text-muted">Belum ada aspek penilaian</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
