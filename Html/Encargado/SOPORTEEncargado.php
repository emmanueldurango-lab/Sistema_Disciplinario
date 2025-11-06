<?php
session_start();
require("../../Conexion.php"); 

$nombre = $_SESSION['usuario'] ?? '';

// Unifica la sesión del ID
$id = $_SESSION['id'] ?? $_SESSION['id_encargado'] ?? null;

// Imagen por defecto
$carpetaBase = "../../imagenes/encargados/";
$foto_perfil = $carpetaBase . "Foto perfil.png";

if ($id) {
    $sql = "SELECT foto_perfil FROM encargado WHERE id_encargado = ? LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($rutaFoto);

    if ($stmt->fetch() && !empty($rutaFoto)) {
        $foto_perfil = $carpetaBase . $rutaFoto . "?t=" . time(); // 👈 evitar caché
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IE San Juan Bautista De La Salle</title>
    <link rel="icon" type="image/x-icon" href="../../imagenes/Logo Colegio.png.png">
    <link rel="stylesheet" href="../../Css/Estilos.css">
    <link rel="stylesheet" href="../../Css/EstilosAsistente.css">
    <link rel="stylesheet" href="../../Css/soporte.css">
    <link rel="stylesheet" href="../../Css/footer.css">
    <script src="../../Java/Chatbot.js"></script>
    <script src="https://kit.fontawesome.com/2450e7ab9e.js" crossorigin="anonymous"></script>
</head>
<body>
    
    <header>
        <a href="perfilEncargado.php" class="boton-imagen"> 
            <div class="marco-foto">
           <img src="<?php echo htmlspecialchars($foto_perfil); ?>"
           alt="Foto de Perfil" 
           class="foto-perfil">
         </div>
        </a>

        <div class="logo-container">
            <img id="Logoinicio" src="../../imagenes/Logo Colegio.png.png" alt="logo compañía" class="logo-img">
            <div class="Titulo-container">
                <h1 id="Nombredelaempresa" class="logo-nombre">Sistema Disciplinario</h1>
                <h3 id="Nombreentidad" class="Entidad-nombre">IE. San Juan Bautista De La Salle</h3>
            </div>
        </div>
        <nav class="caja">
            <a id="boton1" href="InicioEncargado.php" class="nav-link">INICIO</a>
            <a id="boton2" href="Estudiantes.php" class="nav-link">ESTUDIANTES</a>
            <a id="boton3" href="SOPORTEEncargado.php" class="nav-link">SOPORTE</a>
            <a id="boton4" href="TiposFaltasEncargado.php" class="nav-link">TIPOS DE FALTAS</a>
        </nav>
    </header>
    <div class="chatbot-container" id="chatbot">
        <div class="chatbot-header">Asistente</div>
        <div class="chatbot-messages" id="chatbot-messages"></div>
        <div class="chatbot-input">
            <input type="text" id="chatbot-input" placeholder="Escribe un mensaje...">
            <button onclick="sendMessage()">Enviar</button>
        </div>
    </div>

    <button id="chat-toggle" title="¿Necesitas ayuda? ¡Miau!" class="chat" onclick="toggleChatbot()"></button>
<h2>¿Necesitas Ayuda?</h2>

    <div class="faq-container">
        <h2>Preguntas Frecuentes</h2>
        <div class="faq">
          <button>¿Qué pasa si no cumplo con las normas?</button>
          <div class="faq-content">
            <p>
              El incumplimiento de las normas escolares puede derivar en sanciones que varían según la gravedad de la falta, desde amonestaciones hasta suspensión temporal o, en casos graves, expulsión. El objetivo es fomentar un ambiente respetuoso y seguro para todos.
            </p>
          </div>
        </div>

        <div class="faq">
          <button>¿Cómo puedo apelar una sanción?</button>
          <div class="faq-content">
            <p>
              Para apelar una sanción, debes presentar una solicitud formal dentro del plazo establecido (generalmente 3 a 5 días hábiles) ante la oficina de disciplina o a través del sistema en línea. Se revisará el caso para garantizar un proceso justo y transparente.
            </p>
          </div>
        </div>

        <div class="faq">
          <button>¿Cómo puedo estar al tanto del comportamiento de mi hijo/a?</button>
          <div class="faq-content">
            <p>
              Los padres o tutores pueden acceder a reportes de comportamiento a través del sistema en línea o solicitarlos directamente en la institución educativa.
            </p>
          </div>
        </div>

        <div class="faq">
          <button>¿Qué hacer si mi hijo/a recibe una sanción?</button>
          <div class="faq-content">
            <p>
              Es importante dialogar con tu hijo/a para entender la situación, revisar la sanción impuesta y, si es necesario, acudir a la escuela para aclarar dudas o presentar una apelación. Además, se recomienda apoyar a tu hijo/a para mejorar su conducta y evitar futuras sanciones.
            </p>
          </div>
        </div>

        <div class="faq">
          <button>¿Quién puede reportar una falta disciplinaria?</button>
          <div class="faq-content">
            <p>
              Solo las personas autorizadas con el perfil de encargados, como docentes y personal administrativo, pueden reportar faltas disciplinarias a través del sistema. Esto garantiza que los reportes sean gestionados de manera formal y responsable.
          </div>
        </div>
    </div>

        <script>
        function sendMessage() {
            const input = document.getElementById('chatbot-input');
            const messages = document.getElementById('chatbot-messages');

            const userMessage = input.value;
            if (!userMessage.trim()) return;

            const userDiv = document.createElement('div');
            userDiv.className = 'chatbot-message user';
            userDiv.textContent = userMessage;
            messages.appendChild(userDiv);

            const botDiv = document.createElement('div');
            botDiv.className = 'chatbot-message bot';
            botDiv.textContent = getBotResponse(userMessage);
            messages.appendChild(botDiv);

            input.value = '';
            messages.scrollTop = messages.scrollHeight;
        }

        const buttons = document.querySelectorAll(".faq button");
        buttons.forEach(button => {
          button.addEventListener("click", () => {
            const content = button.nextElementSibling;
            content.classList.toggle("open");
          });
        });
    </script>

    <script>
        function sendMessage() {
            const input = document.getElementById('chatbot-input');
            const messages = document.getElementById('chatbot-messages');

            const userMessage = input.value;
            if (!userMessage.trim()) return;

            const userDiv = document.createElement('div');
            userDiv.className = 'chatbot-message user';
            userDiv.textContent = userMessage;
            messages.appendChild(userDiv);

            const botDiv = document.createElement('div');
            botDiv.className = 'chatbot-message bot';
            botDiv.textContent = getBotResponse(userMessage);
            messages.appendChild(botDiv);

            input.value = '';
            messages.scrollTop = messages.scrollHeight;
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
  gsap.registerPlugin(ScrollTrigger);

  gsap.fromTo(
    "#boton1, #boton2, #boton3, #boton4",
    { opacity: 0, x: -100 },
    {
      opacity: 1,
      x: 0,
      duration: 0.6,
      ease: "power3.out",
      stagger: 0.3, 
      scrollTrigger: {
        trigger: ".nav-link",   
        start: "top 100%",  
        end: "bottom 0%" ,  
        toggleActions: "play reverse play reverse"
      }
    }
  );

   gsap.fromTo(
    ".buscar",
    { opacity: 0, x: 0 },
    {
      opacity: 1,
      x: 0,
      duration: 0.6,
      rotate: 360,
      ease: "power3.out",
      stagger: 0.3, 
      scrollTrigger: {
        trigger: ".nav-link",   
        start: "top 100%",  
        end: "bottom 0%" ,  
        toggleActions: "play reverse play reverse"
      }
    }
  );
</script>
<script>
window.addEventListener('pageshow', function(event) {
    // Si la página viene del historial, recarga
    if (event.persisted || window.performance && window.performance.navigation.type === 2) {
        location.reload();
    }
});
</script>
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