<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #000; padding: 5px; }
    th { background: #eee; }
  </style>
</head>
<body>
  <h3>Raport Siswa</h3>
  <p>Nama: {{ $student->name }}<br>
     NIS: {{ $student->nis }}<br>
     Kelas: {{ $student->kelas }}<br>
     Semester: {{ $student->semester }}<br>
     Tahun: {{ $student->tahun_ajaran }}</p>

  @php
    $grouped = $student->scores->groupBy(fn($s) => $s->item->subject->name);
  @endphp

  @foreach($grouped as $subject => $scores)
    <h4>{{ $subject }}</h4>
    <table>
      <thead><tr><th>Uraian</th><th>Aspek</th><th>Nilai</th><th>Catatan</th></tr></thead>
      <tbody>
        @foreach($scores as $s)
        <tr>
          <td>{{ $s->item->title }}</td>
          <td>{{ $s->aspect ?? '-' }}</td>
          <td>{{ $s->value ?? '-' }}</td>
          <td>{{ $s->note ?? '-' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  @endforeach

  <h4>Karakter & Sikap</h4>
  <ul>
    @foreach($student->characterAssessments as $c)
      <li><strong>{{ $c->character->name }}</strong>: {{ $c->description }}</li>
    @endforeach
  </ul>
</body>
</html>
