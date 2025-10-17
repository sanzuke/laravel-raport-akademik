<!DOCTYPE html>
<html>
<head>
  <title>Raport Siswa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
  <nav class="navbar navbar-light bg-light mb-3 shadow-sm">
		<div class="container d-flex justify-content-between align-items-center">
			<a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">🏫 Raport Zahra</a>
			<div>
				@role('admin|guru|ortu')
					<a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-dark">Dashboard</a>
				@endrole
				@role('admin|guru')
					<a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-secondary">Siswa</a>
					<a href="{{ route('subjects.index') }}" class="btn btn-sm btn-outline-primary">Pelajaran</a>
					<a href="{{ route('subject-aspects.index') }}" class="btn btn-sm btn-outline-primary">Aspek Pelajaran</a>
					<a href="{{ route('subject-item-aspects.index') }}" class="btn btn-sm btn-outline-primary me-1">
						Aspek Uraian
					</a>
				@endrole

				@role('admin|guru')
					<a href="{{ route('scores.input') }}" class="btn btn-sm btn-outline-success">Input Nilai</a>
				@endrole
				@role('admin')
					<a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-dark">User Management</a>
				@endrole
				<a href="#" class="btn btn-sm btn-danger" 
					onclick="event.preventDefault();document.getElementById('logout-form').submit();">
					Logout
				</a>
				<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
			</div>
		</div>
	</nav>

  <main class="py-4">@yield('content')</main>
  @yield('scripts')
</body>
</html>
