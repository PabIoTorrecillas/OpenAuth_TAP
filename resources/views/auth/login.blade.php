<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark d-flex align-items-center min-vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card bg-secondary-subtle text-dark shadow">
          <div class="card-body p-5 text-center">
            <h2 class="mb-1">Iniciar Sesión</h2>
            <p class="text-muted mb-4">Elige un proveedor</p>

            @if(session('error'))
              <div class="alert alert-danger">
                {{ session('error') }}
              </div>
            @endif

            <a href="{{ route('auth.social.redirect', 'discord') }}"
               class="btn btn-primary btn-lg w-100 mb-3">
              Continuar con Discord
            </a>

            <a href="{{ route('auth.social.redirect', 'github') }}"
               class="btn btn-dark btn-lg w-100 border border-light">
              Continuar con GitHub
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>