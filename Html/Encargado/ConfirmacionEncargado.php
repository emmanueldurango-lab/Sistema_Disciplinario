<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Encargado</title>
    <link rel="stylesheet" href="../../Css/inicioyregistro.css">
    <link rel="stylesheet" href="../../Css/footer.css">
    <script src="../../Java/Funciones.js" defer></script>
</head>
<body>
    <div class="header">
        <h1>¡Estás ingresando como encargado!</h1>
        <h2>Ingrese el código de verificación brindado por la institución para continuar</h2>
    </div>
    <div class="container">
        <div class="content-box">
            <form id="verification-form" onsubmit="return false;">
                <div class="input-group">
                    <label for="codigo">Código de Verificación</label>
                    <input type="text" id="codigo" placeholder="Ingrese aquí su código" required>
                </div>
                <div class="buttons">
                    <button type="button" onclick="verifyAndRedirect()">Verificar</button>
                    <button type="button" onclick="window.location.href='../../Html/register.html'">Regresar</button>
                </div>
            </form>
        </div>
    </div>
    <footer class="footer">
  <div class="footer-logos">
    <img src="../../imagenes/Logo Colegio.png.png" alt="Logo IE San juan bautista de la salle">
    <img src="../../imagenes/pascual.png" alt="Logo pascual bravo">
    <img src="../../imagenes/LOGOTIPO.png" alt="Logo proyecto" class="logo-empresa">
  </div>

  <div class="footer-creadores">
  <h4>Creado por:</h4>
  <ul>
    <li>Emmanuel Durango Londoño</li>
    <li>Ximena Delgado Alvarez</li>
    <li>Stiven Velez Carvajal</li>
    <li>Andres Camilo Valencia Garcia</li>
    <li>Sebastian de Jesus Garcia Bueno</li>
  </ul>
</div>

  <div class="footer-derechos">
    <p>© 2025 Todos los derechos reservados.</p>
  </div>
</footer>
</body>
</html>
