@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Input Nilai Siswa</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form action="{{ route('scores.store') }}" method="POST">
    @csrf
    <div class="row mb-3">
      <div class="col-md-6">
        <label>Pilih Siswa</label>
        <select name="student_id" class="form-control" required>
          <option value="">-- pilih siswa --</option>
          @foreach($students as $s)
            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->kelas }})</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label>Pilih Mata Pelajaran</label>
        <select name="subject_id" class="form-control" id="subjectSelect" required>
          <option value="">-- pilih pelajaran --</option>
          @foreach($subjects as $subj)
            <option value="{{ $subj->id }}" data-items="{{ $subj->items->toJson() }}">{{ $subj->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div id="itemsContainer"></div>

    <button type="submit" class="btn btn-success mt-3">Simpan Nilai</button>
  </form>
</div>

<script>
document.getElementById('subjectSelect').addEventListener('change', function(){
  let data = this.selectedOptions[0].dataset.items;
  let items = JSON.parse(data || '[]');
  let html = '';
  if(items.length){
    html += '<h5>Uraian Nilai</h5>';
    html += '<table class="table table-bordered"><thead><tr><th>Uraian</th><th>Aspek</th><th>Nilai</th></tr></thead><tbody>';
    items.forEach(item=>{
      ['Tajwid','Tahsin','Makhorijul Huruf','Penerapan'].forEach(aspect=>{
        html += `<tr>
          <td>${item.title}</td>
          <td>${aspect}</td>
          <td><input type="number" name="scores[${item.id}][${aspect}]" class="form-control" min="0" max="100"></td>
        </tr>`;
      });
    });
    html += '</tbody></table>';
  }
  document.getElementById('itemsContainer').innerHTML = html;
});
</script>
@endsection
