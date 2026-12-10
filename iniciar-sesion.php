<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión - Kedoo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="estilos-registro.css">
</head>
<body class="fondo-kedoo-oscuro text-white">

  <div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100 align-items-stretch">

      <!-- Columnas 1 a 6: Zona del formulario -->
      <div class="col-lg-6 d-flex align-items-center py-5 px-3 px-md-4">
        <div class="row justify-content-center w-100 mx-0">
          <!-- 4 columnas centrales de las 6 izquierdas -->
          <div class="col-12 col-sm-10 col-md-8 col-lg-8">

            <div class="text-center mb-4">
              <h1 class="fw-bold display-6 mb-2">Iniciar Sesión</h1>
              <p class="texto-claro-suave small mb-0">Introduce tus credenciales para acceder a tu cuenta</p>
            </div>

            <form action="#" method="post">
              <div class="mb-3">
                <label for="correo" class="form-label small fw-medium">Email</label>
                <input
                  type="email"
                  id="correo"
                  name="correo"
                  class="form-control campo-kedoo"
                  placeholder="Introduce tu email"
                >
              </div>

              <div class="mb-2">
                <label for="contrasena" class="form-label small fw-medium">Contraseña</label>
                <input
                  type="password"
                  id="contrasena"
                  name="contrasena"
                  class="form-control campo-kedoo"
                  placeholder="Introduce tu contraseña"
                >
              </div>

              <div class="mb-4">
                <span class="text-secondary small">¿Olvidaste tu contraseña?</span>
                <a href="restablecer-contrasena.php" class="text-white fw-semibold small text-decoration-none ms-1">
                  Restablecer contraseña
                </a>
              </div>

              <button type="submit" class="btn boton-kedoo w-100 fw-semibold rounded-pill">
                Iniciar sesión
              </button>
            </form>

            <!-- Separador con "o" -->
            <div class="d-flex align-items-center gap-3 my-4 separador-kedoo">
              <hr class="flex-grow-1 m-0">
              <span class="small text-secondary">o</span>
              <hr class="flex-grow-1 m-0">
            </div>

            <p class="text-center texto-claro-suave small mb-3">
              Iniciar sesión con Google o Facebook
            </p>

            <div class="row g-3">
              <div class="col-sm-6">
                <a href="#" class="btn boton-kedoo w-100 fw-semibold rounded-pill">
                  Iniciar con Google
                </a>
              </div>

              <div class="col-sm-6">
                <a href="#" class="btn boton-kedoo w-100 fw-semibold rounded-pill">
                  Iniciar con Facebook
                </a>
              </div>
            </div>

            <p class="text-center text-secondary small mt-4 mb-0">
              ¿No tienes cuenta?
              <a href="registro.php" class="text-white fw-semibold text-decoration-none ms-1">Registrarse</a>
            </p>

          </div>
        </div>
      </div>

      <!-- Columnas 7 a 12: Panel lateral a sangre arriba, abajo y a la derecha -->
      <div class="col-lg-6 p-0 d-flex">
        <div class="panel-kedoo panel-kedoo-derecha w-100 d-flex flex-column justify-content-center">
          <div class="row justify-content-center w-100 mx-0">
            <div class="col-11 col-sm-9 col-lg-8">
              <h2 class="fw-bold display-6 mb-3">Bienvenido a Kedoo</h2>
              <p class="texto-claro-suave mb-0">
                Accede a tu espacio y continúa donde lo dejaste
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

</body>
</html>