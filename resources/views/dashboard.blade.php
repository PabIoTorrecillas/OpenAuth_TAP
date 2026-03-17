<!DOCTYPE html>
<html lang="es">
<head><title>Dashboard</title>
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-5">
  <div class="container">
    <div class="card p-4 shadow-sm">
      <img src="{{ auth()->user()->avatar }}"
           class="rounded-circle mb-3" width="80">
      <h2>¡Hola, {{ auth()->user()->name }}!</h2>
      <p class="text-muted">
        Conectado vía <strong>{{ auth()->user()->provider }}</strong>
      </p>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-danger">Cerrar sesión</button>
      </form>
    </div>
  </div>
</body>
</html>