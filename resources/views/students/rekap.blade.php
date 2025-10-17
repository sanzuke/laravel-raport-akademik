@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Rekap Nilai - {{ $student->name }}</h3>
  <p><strong>NIS:</strong> {{ $student->nis }} |
     <strong>Kelas:</strong> {{ $student->kelas }} |
     <strong>Semester:</strong> {{ $student->semester }} |
     <strong>Tahun:</strong> {{ $student->tahun_ajaran }}</p>

  @foreach($grouped as $subject => $scores)
    <h5 class="mt-4">{{ $subject }}</h5>
    <table class="table table-bordered table-sm">
      <thead><tr><th>Uraian</th><th>Aspek</th><th>Nilai</th><th>Aspek Penilaian</th><th>Uraian Penilaian</th><th>Aspek Penilaian</th><th>Nilai Penilaian</th></tr><thead>
      <tbody>
        @foreach($scores as $s)
          <tr>
            <td>{{ $s->item->title }}</td>
            <td>{{ $s->aspect }}</td>
            <td>{{ $s->value }}</td>
            <td>{{ $s->aspect->name ?? '-' }}</td>
            <td>{{ $score->item->title ?? '-' }}</td>
            <td>{{ $score->aspect ? $score->aspect->name : '-' }}</td>
            <td>{{ $score->value }}</td>

          </tr>
        @endforeach
      </tbody>
    </table>
  @endforeach

  <a href="{{ route('reports.show', $student->id) }}" class="btn btn-success mt-3">📄 Lihat Raport Lengkap</a>
  <a href="{{ route('reports.pdf', $student->id) }}" class="btn btn-danger mt-3">⬇️ Cetak PDF</a>
  <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">← Kembali</a>
</div>
@endsection
