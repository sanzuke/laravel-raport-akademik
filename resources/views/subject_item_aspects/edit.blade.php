@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Edit Aspek Uraian</h3>

  <form action="{{ route('subject-item-aspects.update', $subjectItemAspect->id) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
      <label class="form-label">Uraian</label>
      <select name="subject_item_id" class="form-control" required>
        <option value="">-- Pilih Uraian --</option>
        @foreach($items as $item)
          <option value="{{ $item->id }}" {{ $item->id == $subjectItemAspect->subject_item_id ? 'selected' : '' }}>
            {{ $item->subject->name }} - {{ $item->title }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Aspek</label>
      <input type="text" name="name" class="form-control" value="{{ $subjectItemAspect->name }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Deskripsi (opsional)</label>
      <textarea name="description" class="form-control" rows="3">{{ $subjectItemAspect->description }}</textarea>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('subject-item-aspects.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
