<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Colegio Tecnológico en Informática</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>
<body class="d-flex justify-content-center align-items-center min-vh-100" style="background: linear-gradient(135deg, #40e0d0, #b2f7ef);">

  <div class="card shadow p-4" style="max-width: 400px; border-radius: 1rem; background-color: white;">
    <div class="text-center mb-4">
      <img src="images/logo.png" alt="Logo Colegio" class="mb-3" style="max-width: 100px;" />
      <h2 class="fw-bold" style="color: #008080;">COLEGIO TECNOLÓGICO EN INFORMÁTICA</h2>
    </div>

    <h4 class="mb-4 text-center fw-semibold" style="color: #008080;">INICIAR SESIÓN</h4>

    <form action="validar.php" method="POST" novalidate>
      <div class="mb-3">
        <label for="usuario" class="form-label fw-semibold" style="color: #008080;">Usuario</label>
        <div class="input-group border border-success rounded">
          <span class="input-group-text bg-white border-0" id="usuario-addon">
            <i class="bi bi-person-fill" style="color: #008080;"></i>
          </span>
          <input
            type="text"
            class="form-control border-0"
            id="usuario"
            name="usuario"
            placeholder="Ingresa tu usuario"
            aria-describedby="usuario-addon"
            required
            autocomplete="username"
          />
        </div>
      </div>
      <div class="mb-4">
        <label for="clave" class="form-label fw-semibold" style="color: #008080;">Clave</label>
        <div class="input-group border border-success rounded">
          <span class="input-group-text bg-white border-0" id="clave-addon">
            <i class="bi bi-lock-fill" style="color: #008080;"></i>
          </span>
          <input
            type="password"
            class="form-control border-0"
            id="clave"
            name="clave"
            placeholder="Ingresa tu clave"
            aria-describedby="clave-addon"
            required
            autocomplete="current-password"
          />
        </div>
      </div>
      <button
        type="submit"
        class="btn w-100 fw-bold"
        style="background-color: #90ee90; color: #000; transition: background-color 0.3s ease;"
        onmouseover="this.style.backgroundColor='#ffd700'"
        onmouseout="this.style.backgroundColor='#90ee90'"
      >
        Ingresar
      </button>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
