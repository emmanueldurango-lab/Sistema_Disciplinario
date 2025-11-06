<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Sistema disciplinario IE San Juan Bautista de la Salle</title>
    <link rel="icon" type="image/x-icon" href="../imagenes/Logo Colegio.png.png ">
    <link rel="stylesheet" href="../Css/register.css">
    <link rel="stylesheet" href="../Java/Funciones.jss">
</head>
<body>
  <header>
  <div class="logo-container">
    <img id="Logoinicio" src="../imagenes/Logo Colegio.png.png" alt="Logo de la institución" class="logo-img">
    <div class="Titulo-container">
      <h1 id="Nombredelaempresa" class="logo-nombre">Sistema Disciplinario</h1>
      <h3 id="Nombreentidad" class="Entidad-nombre">IE. San Juan Bautista De La Salle</h3>
    </div>
  </div>
</header>

<h2 id="instruction">Seleccione el tipo de usuario con el que desea registrarse</h2>

<div class="contenedor">
<a href="register_Estudiante.php" class="targeta" id="targeta">
  <img src="../imagenes/Estudiante.png" alt="prueba">
  <h4>Estudiante</h4>
</a>

 <a href="register_Encargado.php" class="targeta" id="targeta">
  <img src="../imagenes/Encargado.png" alt="prueba">
  <h4>Encargado</h4>
</a>
<div class="caja">
        <a href="../index.php" class="boton">Volver</a>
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

    
    splitText(document.getElementById("Nombredelaempresa"));
    splitText(document.getElementById("Nombreentidad"));
    splitText(document.getElementById("instruction"));

    
    gsap.fromTo("#Logoinicio",
      { scale: 0, opacity: 0, rotation: -90 },
      { scale: 1, opacity: 1, rotation: 0, duration: 2, ease: "back.out(1.7)" }
    );

      gsap.to(".boton", {
      opacity: 1,
      x: 0,
      duration: 0.6,
      ease: "power3.out",
      delay: 2.2 
    });

    gsap.from("#Nombredelaempresa span", {
      opacity: 0,
      y: 30,
      duration: 0.6,
      ease: "power3.out",
      stagger: 0.25,
      delay: 2.2 
    });

    gsap.from("#Nombreentidad span", {
      opacity: 0,
      y: 30,
      duration: 0.6,
      ease: "power3.out",
      stagger: 0.2,
      delay: 2.2
    });

    gsap.from("#instruction span", {
      opacity: 0,
      y: 30,
      duration: 0.6,
      ease: "power3.out",
      stagger: 0.2,
      delay: 3 
    });

    gsap.to("#targeta", {
      opacity: 1,
      y: 0,
      duration: 0.6,
      ease: "power3.out",
      stagger: 0.2,
      delay: 4
    });
  </script>
</body>
</html>