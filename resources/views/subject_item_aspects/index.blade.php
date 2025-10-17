@extends('layouts.app')

@section('content')
<div class="container">
  <h3>📘 Master Aspek Turunan per Uraian</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="mb-3">
    <a href="{{ route('subject-item-aspects.create') }}" class="btn btn-primary">+ Tambah Aspek</a>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">← Kembali ke Pelajaran</a>
  </div>

  <table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Pelajaran</th>
        <th>Uraian</th>
        <th>Aspek</th>
        <th>Deskripsi</th>
        <th width="15%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($aspects as $i => $aspect)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $aspect->item->subject->name ?? '-' }}</td>
          <td>{{ $aspect->item->title ?? '-' }}</td>
          <td><strong>{{ $aspect->name }}</strong></td>
          <td>{{ $aspect->description ?? '-' }}</td>
          <td>
            <a href="{{ route('subject-item-aspects.edit', $aspect->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('subject-item-aspects.destroy', $aspect->id) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus aspek ini?')">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada aspek</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
