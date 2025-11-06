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
    <link rel="stylesheet" href="../../Css/footer.css">
    <link rel="stylesheet" href="../../Css/inicio.css">
    <script src="../../Java/Chatbot.js"></script>
    <script src="https://kit.fontawesome.com/2450e7ab9e.js" crossorigin="anonymous"></script>
</head>
<body>
    <header>
        <a href="perfilEncargado.php" class="boton-imagen"> 
            <div class="marco-foto">
                <img src="<?php echo htmlspecialchars($foto_perfil); ?>" 
                alt="Foto de perfil" class="foto-perfil">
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


    <h2>Noticias</h2>
    
    <div class="container">
  <div class="card">
  <div class="red-card">
    <h3>Facebook</h3>
    <iframe
      src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Flasallemanrique%3Flocale%3Des_LA&tabs=timeline&width=300&height=400&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true"
      width="300" height="400"
      style="border:none;overflow:hidden" scrolling="no"
      frameborder="0" allowfullscreen="true"
      allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
    </iframe>
  </div>
</div>

  <!-- 🟣 Instagram -->
  <div class="card">
  <div class="red-card">
    <h3>Instagram</h3>
    <iframe
      src="https://www.instagram.com/lasallemanrique/embed"
      width="300" height="400"
      style="border:none;overflow:hidden"
      scrolling="no" frameborder="0"
      allowtransparency="true">
    </iframe>
  </div>
</div>

  <!-- ⚫ TikTok -->
  <div class="card">
  <div class="red-card">
    <h3>TikTok</h3>
    <blockquote class="tiktok-embed"
      cite="https://www.tiktok.com/@ielasallemanrique/photo/7564902186803563797"
      data-unique-id="ielasallemanrique"
      data-video-id="7564902186803563797"
      style="max-width: 300px; min-width: 220px; height: 400px;">
      <section></section>
    </blockquote>
    <script async src="https://www.tiktok.com/embed.js"></script>
  </div>
</div>

<h2>Informacion</h2>

</div>
   <div class="info">
    <h3>El propósito del Sistema Disciplinario Institucional</h3>
    <p>El propósito de este proyecto, “Sistema Disciplinario IE San Juan Bautista de La Salle”, es brindar una página web que ayude 
      con la organización, automatización y registro de las faltas dentro de la institución.
      Además, busca ofrecer información sobre los tipos de faltas existentes, con el objetivo de concientizar a la comunidad educativa sobre 
      la importancia de la buena convivencia dentro de la institución.</p>
    </div>

</div>
   <div class="info">
    <h3>Objetivo general del sistema</h3>
    <p>Brindar una herramienta digital que facilite la organización, automatización y control de los registros disciplinarios en la institución,
       promoviendo una convivencia armónica y responsable entre los miembros de la comunidad educativa.</p>
    </div>

</div>
   <div class="info">
    <h3>¿lo has visto?</h3>
    <img class="bautista" src="../../imagenes/lo viste.png">
    <p>¿has visto a Bautista? ¡si lo encuentras el podra ayudarte a guiarte por este lugar!</p>
    <p>Es un chatbot que te ayudara con preguntas simples sobre la web</p>
    </div>

    <div class="chatbot-container" id="chatbot">
        <div class="chatbot-header">Asistente</div>
        <div class="chatbot-messages" id="chatbot-messages"></div>
        <div class="chatbot-input">
            <input type="text" id="chatbot-input" placeholder="Escribe un mensaje...">
            <button onclick="sendMessage()">Enviar</button>
        </div>
    </div>

    <button id="chat-toggle" title="¿Necesitas ayuda? ¡Miau!" class="chat" onclick="toggleChatbot()"></button>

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
        trigger: ".buttons",   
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
