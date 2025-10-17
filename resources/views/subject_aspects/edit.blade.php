@extends('layouts.app')

@section('content')
<div class="container">
  <h3>Edit Aspek Penilaian</h3>

  <form action="{{ route('subject-aspects.update', $subjectAspect->id) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
      <label for="subject_id" class="form-label">Mata Pelajaran</label>
      <select name="subject_id" id="subject_id" class="form-control" required>
        <option value="">-- Pilih Pelajaran --</option>
        @foreach($subjects as $subject)
          <option value="{{ $subject->id }}" {{ $subject->id == $subjectAspect->subject_id ? 'selected' : '' }}>
            {{ $subject->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label for="name" class="form-label">Nama Aspek</label>
      <input type="text" name="name" id="name" class="form-control" value="{{ $subjectAspect->name }}" required>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Deskripsi (Opsional)</label>
      <textarea name="description" id="description" rows="3" class="form-control">{{ $subjectAspect->description }}</textarea>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('subject-aspects.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
