@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Tambah Aspek untuk Uraian</h3>

  <form action="{{ route('subject-item-aspects.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label class="form-label">Uraian</label>
      <select name="subject_item_id" class="form-control" required>
        <option value="">-- Pilih Uraian --</option>
        @foreach($items as $item)
          <option value="{{ $item->id }}">{{ $item->subject->name }} - {{ $item->title }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Aspek</label>
      <input type="text" name="name" class="form-control" required placeholder="Contoh: Tajwid">
    </div>

    <div class="mb-3">
      <label class="form-label">Deskripsi (opsional)</label>
      <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('subject-item-aspects.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
