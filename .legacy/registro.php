<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crear cuenta - Kedoo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="estilos-registro.css">
</head>

<body class="fondo-kedoo-oscuro text-white">

  <div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100 align-items-stretch">

      <!-- Columnas 1 a 6: A sangre arriba, abajo y a la izquierda -->
      <div class="col-lg-6 p-0 d-flex">
        <div class="panel-kedoo w-100 d-flex flex-column justify-content-center">
          <div class="row justify-content-center w-100 mx-0">
            <div class="col-11 col-sm-9 col-lg-8">
              <h1 class="fw-bold display-6 mb-3">Únete a Kedoo</h1>
              <p class="texto-claro-suave mb-4">Sigue estos sencillos pasos para crear tu cuenta</p>

              <div class="d-flex flex-column gap-3">
                <div class="paso-item paso-activo d-flex align-items-center gap-3 px-3 py-3 rounded-3">
                  <span class="paso-numero">1</span>
                  <span class="fw-semibold">Crear tu cuenta</span>
                </div>

                <div class="paso-item d-flex align-items-center gap-3 px-3 py-3 rounded-3">
                  <span class="paso-numero">2</span>
                  <span>Configura tus preferencias</span>
                </div>

                <div class="paso-item d-flex align-items-center gap-3 px-3 py-3 rounded-3">
                  <span class="paso-numero">3</span>
                  <span>Configura tu perfil</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Columnas 7 a 12: Zona derecha -->
      <div class="col-lg-6 d-flex align-items-center py-5">
        <div class="row justify-content-center w-100 mx-0">
          <!-- 4 columnas centrales de las 6 derechas (1 columna libre a cada lado) -->
          <div class="col-12 col-sm-10 col-md-8 col-lg-8">

            <div class="text-center mb-4">
              <h2 class="fw-bold display-6 mb-2">Crear una cuenta</h2>
              <p class="texto-claro-suave small mb-0">Introduce tus datos personales para crear tu cuenta</p>
            </div>

            <form action="#" method="post">
              <div class="row g-3 mb-3">
                <div class="col-sm-6">
                  <label for="nombre" class="form-label small fw-medium">Nombre</label>
                  <input type="text" id="nombre" name="nombre" class="form-control campo-kedoo" placeholder="Tu nombre">
                </div>

                <div class="col-sm-6">
                  <label for="apellidos" class="form-label small fw-medium">Apellidos</label>
                  <input type="text" id="apellidos" name="apellidos" class="form-control campo-kedoo"
                    placeholder="Tus apellidos">
                </div>
              </div>

              <div class="mb-3">
                <label for="correo" class="form-label small fw-medium">Email</label>
                <input type="email" id="correo" name="correo" class="form-control campo-kedoo"
                  placeholder="Tu correo electrónico">
              </div>

              <div class="mb-3">
                <label for="contrasena" class="form-label small fw-medium">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" class="form-control campo-kedoo"
                  placeholder="Introduce una contraseña">
              </div>

              <div class="mb-4">
                <label for="repetir_contrasena" class="form-label small fw-medium">Repetir contraseña</label>
                <input type="password" id="repetir_contrasena" name="repetir_contrasena"
                  class="form-control campo-kedoo" placeholder="Repite tu contraseña">
              </div>

              <button type="submit" class="btn boton-kedoo w-100 fw-semibold rounded-pill">
                Crear cuenta
              </button>
            </form>

            <p class="text-center text-secondary small mt-4 mb-0">
              ¿Ya tienes una cuenta?
              <a href="login.php" class="text-white fw-semibold text-decoration-none ms-1">Inicia sesión</a>
            </p>

          </div>
        </div>
      </div>

    </div>
  </div>

</body>

</html>