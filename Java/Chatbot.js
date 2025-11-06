
//RESPUESTAS DEL CHAT BOT

function getBotResponse(message) {
    const lowerMessage = message.toLowerCase();

    if (
        lowerMessage.includes('puto') ||
        lowerMessage.includes('puta') || 
        lowerMessage.includes('webon') || 
        lowerMessage.includes('mal parido') ||
        lowerMessage.includes('carechimba') ||
        lowerMessage.includes('care chimba') ||
        lowerMessage.includes('hijo de puta') ||
        lowerMessage.includes('malparido')
    ) {
        return '¡Hey! no hay necesidad de usar esas palabras mal sonantes, intentalo de nuevo ¡Miau!.';
    } 
    
    else if ( 
        lowerMessage.includes('crear una falta') || 
        lowerMessage.includes('hacer una falta') ||
        lowerMessage.includes('creo una falta') ||
        lowerMessage.includes('registrar una falta') ||
        lowerMessage.includes('registro una falta') ||
        lowerMessage.includes('registro faltas') ||
        lowerMessage.includes('registar faltas') ||
        lowerMessage.includes('hago una falta') 
    ) {
        return '¡Miau! Te dare los pasos para que lo hagas. Primero vas al apartado de "ESTUDIANTES", ahi puedes buscar el estudiante con su documento o nombre. Por ultimo le daras al boton "Crear falta" y ahi vas a llenar el formulario. (SOLO SI ERES UN ENCARGADO).';
    } 
    
    else if (
        lowerMessage.includes('contactar') ||
        lowerMessage.includes('como contacto') || 
        lowerMessage.includes('soporte') || 
        lowerMessage.includes('necesito ayuda')
    ) {
        return 'Si necesitas ayuda, visita la sección "SOPORTE", Ahi te podran ayudar ¡Miau!.';
    } 
    
    else if (
        lowerMessage.includes('hola') || 
        lowerMessage.includes('que tal') || 
        lowerMessage.includes('como estas') || 
        lowerMessage.includes('hi') || 
        lowerMessage.includes('necesito ayuda')||
        lowerMessage.includes('hello')
    ) {
        return 'Hola, ¿cómo puedo ayudarte? ¡Miau! :3';
    } 
    
    else if (
        lowerMessage.includes('ver mis faltas') ||
        lowerMessage.includes('ver faltas') || 
        lowerMessage.includes('visualizar mis faltas') || 
        lowerMessage.includes('encontrar mis faltas') ||
        lowerMessage.includes('que faltas tengo') ||
        lowerMessage.includes('ver las faltas')
    ) {
        return 'oh, Puedes ver tu historial de faltas en la seccion "MIS FALTAS" ¡Miau!.';
    }
    
    else if (
        lowerMessage.includes('Tipos de faltas') ||
        lowerMessage.includes('que faltas hay') || 
        lowerMessage.includes('Cuantas faltas hay') || 
        lowerMessage.includes('las faltas') 
    ) {
        return '¡Miau! Puedes ver las todas faltas y su respectiva sancion en la seccion "TIPOS DE FALTAS".';
    }
    
    else if (
        lowerMessage.includes('gracias') ||
        lowerMessage.includes('muchas gracias') || 
        lowerMessage.includes('te agradezco') || 
        lowerMessage.includes('thanks')
    ) {
        return 'Fue un placer, estare aqui esperando por si necesitas ayuda ¡Miau! :3.';
    }

    else if (
        lowerMessage.includes('adios') ||
        lowerMessage.includes('bay') || 
        lowerMessage.includes('bye') || 
        lowerMessage.includes('nos vemos') || 
        lowerMessage.includes('hasta pronto')
    ) {
        return '¡Oh! Hasta pronto, estare aqui por si me necesitas ¡Miau!';
    }

    else if (
        lowerMessage.includes('cual es tu nombre')||
        lowerMessage.includes('como te llamas') ||
        lowerMessage.includes('quien eres')
) {
        return '¡Miau! Soy Bautista, Mucho gusto. Soy tu asistente virtual que te ayudara a conocer mejor este lugar :3.';
    } else {
        return '¡Vaya! Parece que no he entendido tu pregunta, prueba preguntandome otra cosa ¡Miau! :3.';
    }
}

//LAS OTRAS FUNCIONES DEL CHAT BOT
function toggleChatbot() {
    const chatbot = document.getElementById('chatbot');
    const chatToggle = document.getElementById('chat-toggle');

    if (chatbot.style.display === 'none' || chatbot.style.display === '') {
        chatbot.style.display = 'flex';
        chatToggle.textContent = 'X'; // Cambiar texto a "X"
        chatToggle.classList.remove('chat');
        chatToggle.classList.add('close'); // Aplicar estilo pequeño y cambiar la imagen
    } else {
        chatbot.style.display = 'none';
        chatToggle.textContent = ''; // Cambiar texto a "Chat"
        chatToggle.classList.remove('close');
        chatToggle.classList.add('chat'); // Aplicar estilo grande y cambiar la imagen
    }
}

        

