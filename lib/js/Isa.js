//Isa es nuestro asistente Virtual - ADG
//Fecha: 2024-02-01
//@Autor:Christian Bula Martinez.
let isRecording = false; // Estado inicial del botón
let mediaStream = null;  // Para almacenar el stream de audio

const detenerAudio = () => {
  if ('speechSynthesis' in window) {
    window.speechSynthesis.cancel(); // Detiene la reproducción de voz
  }
};

const apagarMicrofono =()=>{

  if (mediaStream) {
    mediaStream.getTracks().forEach(track => track.stop()); // Detiene todos los tracks
    mediaStream = null;
  }

  $(".status").html('Inactivo');
  $(".start-recording").find("i").removeClass("fa-microphone fa-fade text-danger").addClass("fa-microphone-slash")
  isRecording = false; // Cambiar el estado
  detenerAudio();
}

$(function(){

  $(".start-recording").click(function(){
    if (isRecording) {
      apagarMicrofono();
    } else {
      /*
      // Solicitar acceso al micrófono
      navigator.mediaDevices.getUserMedia({ audio: true })
        .then(function(stream) {
          mediaStream = stream;
          
          $(".status").html('Activo');
          $(".start-recording").find("i").removeClass("fa-microphone-slash").addClass("fa-microphone fa-fade text-danger")
          isRecording = true; // Cambiar el estado
          iniciarReconocimientoNoTraduccion()

        })
        .catch(function(err) {
          //document.getElementById('status').innerText = 'Error: ' + err.message;
          $(".status").html(err.message);
        });*/
        $(".status").html('Activo');
        $(".start-recording").find("i").removeClass("fa-microphone-slash").addClass("fa-microphone fa-fade text-danger")
        isRecording = true; // Cambiar el estado
        iniciarReconocimientoNoTraduccion()
    }  
    
  })

})


const traducirAVoz = (texto) => {
  $("#textoReconocido").text(texto);

  // Verificar si el navegador admite la síntesis de voz
  if ('speechSynthesis' in window) {
    var synth = window.speechSynthesis;
    var mensaje = new SpeechSynthesisUtterance(texto);

    // Establecer el idioma
    mensaje.lang = 'es-US'; // Cambiado a 'es-ES' para español de España, prueba con 'es-US' si es necesario

    // Manejar el evento 'end' para saber cuándo termina la síntesis
    mensaje.onend = () => {
      console.log('La síntesis de voz ha terminado.');
    };

    // Manejar errores
    mensaje.onerror = (event) => {
      console.error('Error en la síntesis de voz:', event.error);
    };

    // Hablar el mensaje
    synth.speak(mensaje);
  } else {
    alert('Tu navegador no admite la síntesis de voz.');
  }
};


const iniciarVozATexto = (input = null, ob) => {
  //$(ob).find('i').addClass('fa-fade');
  //$(ob).find('i').css('color', '#f52b14');

  if ('SpeechRecognition' in window || 'webkitSpeechRecognition' in window) {
    var recognition = new(window.SpeechRecognition || window.webkitSpeechRecognition)();
    recognition.lang = 'es-419';
    recognition.start();
    recognition.onresult = function (event) {
      var textoReconocido = event.results[0][0].transcript;

      // Establecer el valor del input
      $("#" + input).val(quitarTildes(textoReconocido));

      // Desencadenar eventos de teclado para activar el autocompletar
      var keyupEvent = $.Event('keyup', {
        keyCode: 13,
        which: 13
      });
      $("#" + input).trigger(keyupEvent);

      var inputEvent = $.Event('input');
      $("#" + input).trigger(inputEvent);

      // Restaurar estilos y clases
      //$(ob).find('i').removeClass('fa-fade');
      //$(ob).find('i').css('color', '');
    };
    recognition.onerror = function (event) {
      console.error('Error en el reconocimiento de voz:', event.error);
      traducirAVoz('Hubo un error en el reconocimiento de voz. Por favor, inténtalo nuevamente.');
      setTimeout(function(){
        apagarMicrofono();
        return;
      },6000)
      //$(ob).find('i').removeClass('fa-fade');
     // $(ob).find('i').css('color', '');
    };
  } else {
    Swal.fire('Oops', 'Tu navegador no admite el reconocimiento de voz.', 'error');

   // $(ob).find('i').removeClass('fa-fade');
  }
}

const iniciarReconocimientoNoTraduccion = () => {
  if ('SpeechRecognition' in window || 'webkitSpeechRecognition' in window) {
    const recognition = new(window.SpeechRecognition || window.webkitSpeechRecognition)();
    recognition.lang = 'es-419';
    recognition.start();

    recognition.onresult = async function (event) {
      const textoReconocido = quitarTildes(event.results[0][0].transcript);
      document.getElementById('textoReconocido').textContent = 'Texto Reconocido: ' + textoReconocido;

      // Lista de comandos y respuestas asociadas
		const comandos = [
		  {clave: 'ventas Medellin',respuesta: '2100', tipo: 'C'},
          {clave: 'ventas Barranquilla',respuesta: '2400', tipo: 'C'},
          {clave: 'ventas Cali',respuesta: '2300', tipo: 'C'},
          {clave: 'ventas Bogota', respuesta: '2200', tipo: 'C'},
          {clave: 'ventas Monteria',respuesta: '1100' , tipo: 'C'},
          {clave: 'ventas Cartagena',respuesta: '1200', tipo: 'C'},
          {clave: 'tu nombre',respuesta: 'Hola, mucho gusto mi nombre es Isa, tu asistente virtual Multi-Roma, sin presumir, el mejor distribuidor de medicamentos de colombia.', tipo: 'V'},
          {clave: 'bandida',respuesta: 'La única bandida se llama, Cesar arroyo y él no está en este momento. Pero lo puedo llamar si gustas.', tipo: 'V'},
          {clave: 'Benito Garcia',respuesta: 'Es nuestro gerente general.', tipo: 'V'},
		  {clave: 'ser mi novia',respuesta: 'Me halagas, pero la verdad ya estoy comprometida con mi trabajo.', tipo: 'V'},
      ];

      // Buscar coincidencias en los comandos
      const respuesta = buscarCoincidenciaFlexible(textoReconocido, comandos);

      if (respuesta === 0) {
        await traducirAVoz('No entendí el comando. Por favor, sé más específico o intenta nuevamente.');
        setTimeout(function(){
          apagarMicrofono();
          return;
        },6000)

      } else {

        const esConsulta = comandos.find(cmd => cmd.respuesta === respuesta);

        if (esConsulta.tipo === 'C') {
          try {
            const resp = await ventasHoraOficina(respuesta);
            setTimeout(function(){
              apagarMicrofono();
            },27000)
            
          } catch (error) {
            console.error('Error al obtener ventas por hora:', error);
            traducirAVoz('Hubo un error al obtener la información de ventas. Por favor, inténtalo nuevamente.');
            setTimeout(function(){
              apagarMicrofono();
              return;
            },6000)
          }
        } else {
          traducirAVoz(respuesta);
        }
      }
    };

    recognition.onerror = function (event) {
      console.error('Error en el reconocimiento de voz:', event.error);
      traducirAVoz('Hubo un error en el reconocimiento de voz. Por favor, inténtalo nuevamente.');
      setTimeout(function(){
        apagarMicrofono();
        return;
      },6000)
    };
  } else {
    alert('Tu navegador no admite el reconocimiento de voz.');
  }
};


function buscarCoincidenciaFlexible(texto, comandos) {
  var textoLowerCase = texto.toLowerCase();
  for (var i = 0; i < comandos.length; i++) {
    var palabrasClave = comandos[i].clave.split(' ');
    // Verificar si todas las palabras clave están presentes en el texto
    var todasPresentes = palabrasClave.every(function (palabra) {
      return textoLowerCase.includes(palabra.toLowerCase());
    });

    if (todasPresentes) {
      return comandos[i].respuesta;
    }
  }

  return 0;
}

function quitarTildes(cadena) {
  // Mapa de caracteres con tildes y sus correspondientes sin tildes
  const mapaTildes = {
    'á': 'a',
    'é': 'e',
    'í': 'i',
    'ó': 'o',
    'ú': 'u',
    'ü': 'u',
    'ñ': 'n',
    'Á': 'A',
    'É': 'E',
    'Í': 'I',
    'Ó': 'O',
    'Ú': 'U',
    'Ü': 'U',
    'Ñ': 'N'
  };

  // Utilizar una expresión regular para reemplazar caracteres con tildes
  return cadena.replace(/[áéíóúüñÁÉÍÓÚÜÑ]/g, (letra) => mapaTildes[letra] || letra);
}
//--functiones de consulta
function roundToNearestThousand(num) {
  if (num < 1000000) {
    return num; // Retorna el número original si es menor a un millón
  }
  // Redondea el número a la unidad de mil más cercana
  return Math.round(num / 1000) * 1000;
}
const ventasHoraOficina = async (oficina) => {
  let nOficina = '';
  let zona = '';
  let org = '';
  switch (oficina) {
    case '1100':
      nOficina = 'monteria';
      zona = '11';
      org = '1000';
      break;
    case '1200':
      nOficina = 'cartagena';
      zona = '12';
      org = '1000';
      break;
    case '2100':
      nOficina = 'medellin';
      zona = '21';
      org = '2000';
      break;
    case '2200':
      nOficina = 'bogota';
      zona = '22';
      org = '2000';
      break;
    case '2300':
      nOficina = 'cali';
      zona = '23';
      org = '2000';
      break;
    case '2400':
      nOficina = 'barranquilla';
      zona = '24';
      org = '2000';
      break;
  }
  let texto = '';
  const data = {
    link: "../models/voice.php",
    op: "ventas_hora",
    oficina: oficina,
    zona: zona,
    org: org
  };
  try {
    const resp = await enviarPeticion(data);
    if (resp.datos.length > 0) {
      let nPedidos = 0;
      let vPedidos = 0;
      let vDevoluciones = 0;
      let vFacturacion = 0;
      let vDescuentos = 0;
      resp.datos.forEach((d) => {
        if (d.TIPO == 'V') {
          nPedidos = formatNum(d.CANT_PED);
          vPedidos = formatNum(roundToNearestThousand(d.VALOR_NETO));
          vFacturacion = formatNum(roundToNearestThousand(d.FACTURADO));
        } else {
          vDevoluciones = formatNum(roundToNearestThousand(d.VALOR_NETO));
        }
      });
		traducirAVoz(`Para la oficina de ${nOficina}, el día de hoy se ha registrado lo siguiente.`);
		traducirAVoz(`${nPedidos} pedidos por valor de ${vPedidos} pesos.`);
		traducirAVoz(`facturación por valor de ${vFacturacion} pesos.`);
		traducirAVoz(`y ${vDevoluciones} pesos por concepto de devoluciones.`);

    } else {
      texto = 'Lo siento, para el dia de hoy no hay información.';
    }


  } catch (e) {
    texto = `lo siento mucho ha ocurrido un error y no he podido obtener la informacion, intentalo mas tarde.`;
  }
  return texto;
}
