<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema disciplinario IE San Juan Bautista de la Salle</title>
  <link rel="icon" type="image/x-icon" href="imagenes/Logo Colegio.png.png">
  <link rel="stylesheet" href="Css/Principal.css">
</head>
<body>
  <style> body {overflow-x: hidden;} </style>
  
  <div class="header">
    <img id="LogoColegio" src="imagenes/Logo Colegio.png.png" alt="Logo Colegio">
    <h1 id="titulo1">SISTEMA DISCIPLINARIO</h1>
    <h2 id="titulo2">I.E San Juan Bautista De La Salle</h2>
  </div>

  <div class="buttons">
    <button id="login-btn" onclick="window.location.href='Html/login.php'">Iniciar Sesión</button>
    <button id="register-btn" onclick="window.location.href='Html/register.php'">Registrarse</button>
  </div>

  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

  <script>
    
    function splitText(element) {
      let text = element.innerText;
      let words = text.split(" ");
      element.innerHTML = ""; 
      words.forEach(word => {
        let span = document.createElement("span");
        span.innerText = word + " ";
        element.appendChild(span);
      });
    }

    
    splitText(document.getElementById("titulo1"));
    splitText(document.getElementById("titulo2"));

    
    gsap.fromTo("#LogoColegio",
      { scale: 0, opacity: 0, rotation: -90 },
      { scale: 1, opacity: 1, rotation: 0, duration: 2, ease: "back.out(1.7)" }
    );

    
    gsap.from("#titulo1 span", {
      opacity: 0,
      y: 30,
      duration: 0.6,
      ease: "power3.out",
      stagger: 0.25,
      delay: 2.2 
    });

    gsap.from("#titulo2 span", {
      opacity: 0,
      y: 30,
      duration: 0.6,
      ease: "power3.out",
      stagger: 0.2,
      delay: 3 
    });

    gsap.to("#login-btn", {
  x: 0,
  opacity: 1,
  duration: 1.5,
  ease: "power3.out",
  delay: 4.2
});


gsap.to("#register-btn", {
  x: 0,
  opacity: 1,
  duration: 1.5,
  ease: "power3.out",
  delay: 4.2
});
  </script>
</body>
</html>
