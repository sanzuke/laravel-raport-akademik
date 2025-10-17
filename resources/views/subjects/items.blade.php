@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Uraian Mata Pelajaran: {{ $subject->name }}</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form action="{{ url('subjects/'.$subject->id.'/items') }}" method="POST" class="mb-4">
    @csrf
    <div class="row">
      <div class="col-md-4">
        <input type="text" name="title" placeholder="Judul Uraian" class="form-control" required>
      </div>
      <div class="col-md-5">
        <input type="text" name="description" placeholder="Deskripsi (opsional)" class="form-control">
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary">+ Tambah Uraian</button>
      </div>
    </div>
  </form>

  <table class="table table-bordered">
    <thead><tr><th>No</th><th>Judul</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($items as $i=>$item)
      <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $item->title }}</td>
        <td>{{ $item->description ?? '-' }}</td>
        <td>
          <form action="{{ url('subjects/items/'.$item->id.'/delete') }}" method="POST">
            @csrf @method('DELETE')
            <button onclick="return confirm('Hapus uraian ini?')" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <a href="{{ route('subjects.index') }}" class="btn btn-secondary">← Kembali</a>
</div>
@endsection
