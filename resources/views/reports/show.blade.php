@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Raport - {{ $student->name }} ({{ $student->nis }})</h2>
  <p>Kelas: {{ $student->kelas }} | Semester: {{ $student->semester }} | Tahun: {{ $student->tahun_ajaran }}</p>

  @php
    $grouped = $student->scores->groupBy(function($s){ return $s->item->subject->name; });
  @endphp

  @foreach($grouped as $subjectName => $scores)
    <h4>{{ $subjectName }}</h4>
    <table class="table table-sm">
      <thead>
        <tr><th>Uraian</th><th>Aspek</th><th>Nilai</th><th>Catatan</th></tr>
      </thead>
      <tbody>
        @foreach($scores as $sc)
          <tr>
            <td>{{ $sc->item->title }}</td>
            <td>{{ $sc->aspect }}</td>
            <td>{{ $sc->value }}</td>
            <td>{{ $sc->note }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endforeach

  <h4>Karakter & Sikap</h4>
  <ul>
    @foreach($student->characterAssessments as $c)
      <li><strong>{{ $c->character->name }}:</strong> {!! $c->description !!}</li>
    @endforeach
  </ul>

  <a href="{{ route('reports.pdf',$student->id) }}" class="btn btn-primary">Export PDF</a>
</div>
@endsection
