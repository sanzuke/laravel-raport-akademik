@extends('layouts.app')

@section('content')
<div class="container">
  <h3>🧮 Input Nilai Siswa (Aspek turunan berdasarkan Uraian)</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form action="{{ route('scores.store') }}" method="POST" id="scoreForm">
    @csrf
    <div class="row g-2 mb-3">
      <div class="col-md-4">
        <label class="form-label">Siswa</label>
        <select name="student_id" id="student_id" class="form-control" required>
          <option value="">-- Pilih Siswa --</option>
          @foreach($students as $st)
            <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->kelas }})</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Pelajaran</label>
        <select name="subject_id" id="subject_id" class="form-control" required>
          <option value="">-- Pilih Pelajaran --</option>
          @foreach($subjects as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Uraian (Item)</label>
        <select name="subject_item_id" id="subject_item_id" class="form-control" required>
          <option value="">-- Pilih Uraian --</option>
          {{-- akan diisi via AJAX ketika pilih subject --}}
        </select>
      </div>
    </div>

    <div id="aspectsContainer" class="mb-3">
      {{-- jika item punya aspek -> akan muncul field per aspek
          jika tidak punya aspek -> tampil input single value --}}
      <div class="alert alert-info">Pilih mata pelajaran & uraian terlebih dahulu.</div>
    </div>

    <button class="btn btn-success">Simpan Nilai</button>
  </form>

  {{-- TABEL NILAI EXISTING (opsional) --}}
  <hr>
  <h5>Daftar Nilai Terakhir</h5>
  <table class="table">
    <thead><tr><th>#</th><th>Siswa</th><th>Pelajaran</th><th>Uraian</th><th>Aspek</th><th>Nilai</th></tr></thead>
    <tbody>
      @foreach($scores as $i => $sc)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $sc->student->name ?? '-' }}</td>
          <td>{{ $sc->item->subject->name ?? '-' }}</td>
          <td>{{ $sc->item->title ?? '-' }}</td>
          <td>{{ $sc->aspect->name ?? '-' }}</td>
          <td>
            <input class="form-control form-control-sm score-input" type="number" value="{{ $sc->value }}" data-id="{{ $sc->id }}" min="0" max="100">
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection

@push('scripts')
    <script>
        // Script from the child view
        console.log('Script from child view loaded.');
    </script>
@endpush

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  // when subject selected -> load items
  $('#subject_id').on('change', function(){
    console.log('subject changed');
    let subjectId = $(this).val()
    $('#subject_item_id').html('<option>Memuat...</option>');
    $('#aspectsContainer').html('<div class="alert alert-info">Pilih uraian...</div>');
    if(!subjectId){ $('#subject_item_id').html('<option value="">-- Pilih Uraian --</option>'); return; }

    $.get('/subjects/' + subjectId + '/items', function(items){
      let opts = '<option value="">-- Pilih Uraian --</option>';
      items.forEach(i => {
        opts += `<option value="${i.id}" data-has-aspects="${i.aspects && i.aspects.length ? 1 : 0}">${i.title}</option>`;
      });
      $('#subject_item_id').html(opts);
    });
  });

  // when item selected -> load aspects for that item
  $('#subject_item_id').on('change', function(){
    let itemId = $(this).val();
    $('#aspectsContainer').html('<div class="alert alert-info">Memuat aspek...</div>');
    if(!itemId){ $('#aspectsContainer').html(''); return; }

    $.get('/subject-items/' + itemId + '/aspects', function(aspects){
      if(aspects.length){
        // tampilkan input per aspek (name="aspects[aspect_id]")
        let html = '<h6>Aspek penilaian</h6><div class="row g-2">';
        aspects.forEach(a => {
          html += `<div class="col-md-6 mb-2">
            <label class="form-label">${a.name}</label>
            <input type="number" name="aspects[${a.id}]" class="form-control" min="0" max="100" required>
          </div>`;
        });
        html += '</div>';
        $('#aspectsContainer').html(html);
      } else {
        // tidak ada aspek -> tampilkan single input 'value'
        let html = `<div class="mb-3">
          <label class="form-label">Nilai</label>
          <input type="number" name="value" class="form-control" min="0" max="100" required>
        </div>`;
        $('#aspectsContainer').html(html);
      }
    });
  });

  // inline update existing scores
  $(document).on('change', '.score-input', function(){
    let id = $(this).data('id');
    let value = $(this).val();
    $.post("{{ route('scores.updateInline') }}", {
      _token: "{{ csrf_token() }}",
      id: id, value: value
    }).done(function(res){
      if(res.success){
        // flash small highlight
      }
    }).fail(function(){
      alert('Gagal menyimpan perubahan.');
    });
  });

});
</script>
@endsection
