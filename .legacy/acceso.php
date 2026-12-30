<?php
$vistaInicial = (isset($_GET['vista']) && $_GET['vista'] === 'login') ? 'login' : 'registro';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $vistaInicial === 'login' ? 'Iniciar sesión' : 'Crear cuenta' ?> - Kedoo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="estilos-registro.css">
</head>
<body class="fondo-kedoo-oscuro text-white">

  <div class="container-fluid min-vh-100 p-0 overflow-hidden">
    <div id="contenedor-acceso" class="row g-0 min-vh-100 align-items-stretch escenari-acceso <?= $vistaInicial === 'login' ? 'modo-login' : 'modo-registro' ?>">

      <!-- BLOQUE PANEL IMAGEN (Izquierda en registro / Se desliza a la derecha en login) -->
      <div id="columna-panel" class="col-lg-6 p-0 d-flex bloque-deslizante bloque-panel">
        <div id="panel-imagen" class="panel-kedoo w-100 d-flex flex-column justify-content-center">

          <!-- Contenido del panel para REGISTRO -->
          <div id="contenido-panel-registro" class="contenido-fade row justify-content-center w-100 mx-0 <?= $vistaInicial === 'login' ? 'oculto' : '' ?>">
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

          <!-- Contenido del panel para INICIAR SESIÓN -->
          <div id="contenido-panel-login" class="contenido-fade row justify-content-center w-100 mx-0 <?= $vistaInicial === 'login' ? '' : 'oculto' ?>">
            <div class="col-11 col-sm-9 col-lg-8">
              <h2 class="fw-bold display-6 mb-3">Bienvenido a Kedoo</h2>
              <p class="texto-claro-suave mb-0">
                Accede a tu espacio y continúa donde lo dejaste
              </p>
            </div>
          </div>

        </div>
      </div>

      <!-- BLOQUE FORMULARIO (Derecha en registro / Se desliza a la izquierda en login) -->
      <div id="columna-formulario" class="col-lg-6 d-flex align-items-center py-5 px-3 px-md-4 bloque-deslizante bloque-formulario">
        <div class="row justify-content-center w-100 mx-0">
          <div class="col-12 col-sm-10 col-md-8 col-lg-8">

            <!-- FORMULARIO REGISTRO -->
            <div id="formulario-registro" class="contenido-fade <?= $vistaInicial === 'login' ? 'oculto' : '' ?>">
              <div class="text-center mb-4">
                <h2 class="fw-bold display-6 mb-2">Crear una cuenta</h2>
                <p class="texto-claro-suave small mb-0">Introduce tus datos personales para crear tu cuenta</p>
              </div>

              <form action="#" method="post">
                <div class="row g-3 mb-3">
                  <div class="col-sm-6">
                    <label for="nombre" class="form-label small fw-medium">Nombre</label>
                    <input
                      type="text"
                      id="nombre"
                      name="nombre"
                      class="form-control campo-kedoo"
                      placeholder="Tu nombre"
                    >
                  </div>

                  <div class="col-sm-6">
                    <label for="apellidos" class="form-label small fw-medium">Apellidos</label>
                    <input
                      type="text"
                      id="apellidos"
                      name="apellidos"
                      class="form-control campo-kedoo"
                      placeholder="Tus apellidos"
                    >
                  </div>
                </div>

                <div class="mb-3">
                  <label for="correo_registro" class="form-label small fw-medium">Email</label>
                  <input
                    type="email"
                    id="correo_registro"
                    name="correo_registro"
                    class="form-control campo-kedoo"
                    placeholder="Tu correo electrónico"
                  >
                </div>

                <div class="mb-3">
                  <label for="contrasena_registro" class="form-label small fw-medium">Contraseña</label>
                  <input
                    type="password"
                    id="contrasena_registro"
                    name="contrasena_registro"
                    class="form-control campo-kedoo"
                    placeholder="Introduce una contraseña"
                  >
                </div>

                <div class="mb-4">
                  <label for="repetir_contrasena" class="form-label small fw-medium">Repetir contraseña</label>
                  <input
                    type="password"
                    id="repetir_contrasena"
                    name="repetir_contrasena"
                    class="form-control campo-kedoo"
                    placeholder="Repite tu contraseña"
                  >
                </div>

                <button type="submit" class="btn boton-kedoo w-100 fw-semibold rounded-pill">
                  Crear cuenta
                </button>
              </form>

              <p class="text-center text-secondary small mt-4 mb-0">
                ¿Ya tienes una cuenta?
                <a href="?vista=login" id="ir-a-login" class="text-white fw-semibold text-decoration-none ms-1">
                  Inicia sesión
                </a>
              </p>
            </div>

            <!-- FORMULARIO INICIAR SESIÓN -->
            <div id="formulario-login" class="contenido-fade <?= $vistaInicial === 'login' ? '' : 'oculto' ?>">
              <div class="text-center mb-4">
                <h2 class="fw-bold display-6 mb-2">Iniciar Sesión</h2>
                <p class="texto-claro-suave small mb-0">Introduce tus credenciales para acceder a tu cuenta</p>
              </div>

              <form action="#" method="post">
                <div class="mb-3">
                  <label for="correo_login" class="form-label small fw-medium">Email</label>
                  <input
                    type="email"
                    id="correo_login"
                    name="correo_login"
                    class="form-control campo-kedoo"
                    placeholder="Introduce tu email"
                  >
                </div>

                <div class="mb-2">
                  <label for="contrasena_login" class="form-label small fw-medium">Contraseña</label>
                  <input
                    type="password"
                    id="contrasena_login"
                    name="contrasena_login"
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
                <a href="?vista=registro" id="ir-a-registro" class="text-white fw-semibold text-decoration-none ms-1">
                  Registrarse
                </a>
              </p>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>

  <script>
    const contenedorAcceso = document.getElementById('contenedor-acceso');
    const formRegistro = document.getElementById('formulario-registro');
    const formLogin = document.getElementById('formulario-login');
    const panelRegistro = document.getElementById('contenido-panel-registro');
    const panelLogin = document.getElementById('contenido-panel-login');

    const irALogin = document.getElementById('ir-a-login');
    const irARegistro = document.getElementById('ir-a-registro');

    let animando = false;

    function cambiarVista(destino) {
      if (animando) return;
      const esLoginActual = contenedorAcceso.classList.contains('modo-login');
      if ((destino === 'login' && esLoginActual) || (destino === 'registro' && !esLoginActual)) {
        return;
      }

      animando = true;

      // 1. Atenuamos el texto/campos salientes mientras los bloques viajan
      if (destino === 'login') {
        formRegistro.classList.add('oculto');
        panelRegistro.classList.add('oculto');
        contenedorAcceso.classList.remove('modo-registro');
        contenedorAcceso.classList.add('modo-login');
        document.title = 'Iniciar sesión - Kedoo';
        history.replaceState(null, '', '?vista=login');
      } else {
        formLogin.classList.add('oculto');
        panelLogin.classList.add('oculto');
        contenedorAcceso.classList.remove('modo-login');
        contenedorAcceso.classList.add('modo-registro');
        document.title = 'Crear cuenta - Kedoo';
        history.replaceState(null, '', '?vista=registro');
      }

      // 2. Mostramos el contenido entrante a mitad del recorrido para que acompañe el movimiento
      setTimeout(() => {
        if (destino === 'login') {
          formLogin.classList.remove('oculto');
          panelLogin.classList.remove('oculto');
        } else {
          formRegistro.classList.remove('oculto');
          panelRegistro.classList.remove('oculto');
        }
      }, 240);

      // 3. Liberamos el bloqueo al terminar la animación de deslizamiento
      setTimeout(() => {
        animando = false;
      }, 700);
    }

    irALogin.addEventListener('click', (e) => {
      e.preventDefault();
      cambiarVista('login');
    });

    irARegistro.addEventListener('click', (e) => {
      e.preventDefault();
      cambiarVista('registro');
    });
  </script>

</body>
</html>