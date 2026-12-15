// Presentacion de cada urgencia (los minutos que la definen estan en Core_Model_Vuelos)
const URGENCIAS = {
  alta: { clase: "urgente", etiqueta: "URGENTE" },
  media: { clase: "atencion", etiqueta: "PRÓXIMO" },
  baja: { clase: "atiempo", etiqueta: "A TIEMPO" },
};

const DIAS = ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"];
const MESES = [
  "ene", "feb", "mar", "abr", "may", "jun",
  "jul", "ago", "sep", "oct", "nov", "dic",
];

// El vuelo ya salio y la maleta sigue sin reclamar: en rojo, sin etiqueta
function claseFila(item) {
  if (item.urgencia === "salio") {
    return "urgente";
  }
  return URGENCIAS[item.urgencia] ? URGENCIAS[item.urgencia].clase : "";
}

// Las celdas sin dato van con un guion tenue
function valorCelda(valor) {
  return valor && valor !== "—" ? valor : '<span class="sin-dato">—</span>';
}

// Tiempo restante con su etiqueta (URGENTE, PRÓXIMO o A TIEMPO); "Salió" y "Cancelado" van sin etiqueta
function tiempoRestante(item) {
  const urgencia = URGENCIAS[item.urgencia];
  return (
    valorCelda(item.tiempo_restante) +
    (urgencia ? ` <span class="etiqueta">${urgencia.etiqueta}</span>` : "")
  );
}

// Pantallas de maletas no reclamadas: cada vista tiene un solo tbody y consulta solo su lista
$(document).ready(function () {
  const intervalTime = 10000; // 10 segundos
  const requestTimeout = 20000; // 20 segundos

  function filaMaleta(item, esOver) {
    return `
                <tr class="${claseFila(item)}">
                    <td>${item.maleta_codigo}</td>
                    <td>${item.aerolinea_imagen ? `<img src="/images/${item.aerolinea_imagen}" alt="">` : item.aerolinea_nombre}</td>
                    <td class="vuelo${item.vuelo.indexOf("Manual") === 0 ? " vuelo-manual" : ""}">${valorCelda(item.vuelo)}</td>
                    <td>${valorCelda(item.salida)}</td>
                    <td class="tiempo-restante">${tiempoRestante(item)}</td>
                    <td><span class="estado${item.pendiente ? "" : " estado-reclamada"}">${item.maleta_estado}</span></td>
                    <td>${item.tiempo_espera}</td>
                    <td>${item.maleta_fingreso}</td>
                    <td>${item.maleta_hingreso}</td>
                    ${esOver ? `<td>${item.maleta_over_tipo}</td>` : ""}
                </tr>
            `;
  }

  function iniciarPantalla(selector, url, esOver) {
    const $tbody = $(selector);
    if ($tbody.length === 0) {
      return;
    }
    let maletas = [];
    let siguiente = 0; // primera maleta de la proxima pagina
    let ultimaConsulta = null; // hora de la ultima consulta exitosa
    let conectado = true;

    function dosDigitos(numero) {
      return String(numero).padStart(2, "0");
    }

    // Reloj en hora de Bogota (UTC-5 todo el año), sin depender de la zona horaria del televisor
    function actualizarBarra() {
      const ahora = new Date(Date.now() - 5 * 60 * 60 * 1000);
      $("#pantallaFecha").text(
        `${DIAS[ahora.getUTCDay()]} ${ahora.getUTCDate()} ${MESES[ahora.getUTCMonth()]}`,
      );
      $("#pantallaHora").text(
        `${dosDigitos(ahora.getUTCHours())}:${dosDigitos(ahora.getUTCMinutes())}`,
      );

      $("#pantallaConexion").toggleClass("sin-conexion", !conectado);
      if (!conectado || ultimaConsulta) {
        $("#pantallaConexionEstado").text(conectado ? "En vivo" : "Sin conexión");
      }
      if (ultimaConsulta) {
        const segundos = Math.max(
          0,
          Math.floor((Date.now() - ultimaConsulta) / 1000),
        );
        const hace =
          segundos < 60 ? `${segundos} s` : `${Math.floor(segundos / 60)} min`;
        $("#pantallaActualizado").text(`· actualizado hace ${hace}`);
      }
    }

    // Cuenta toda la lista, no solo la pagina visible
    function actualizarContadores() {
      const contar = (condicion) => maletas.filter(condicion).length;
      const urgentes = contar((item) => item.urgencia === "alta");
      const proximos = contar((item) => item.urgencia === "media");
      $("#contadorUrgentes").text(
        `${urgentes} ${urgentes === 1 ? "urgente" : "urgentes"}`,
      );
      $("#contadorProximos").text(
        `${proximos} ${proximos === 1 ? "próximo" : "próximos"}`,
      );
      $("#contadorEspera").text(
        `${contar((item) => item.pendiente)} en espera`,
      );
    }

    function consultar() {
      $.ajax({
        url: url,
        method: "post",
        dataType: "json",
        timeout: requestTimeout,
        success: function (response) {
          if (
            response &&
            response.status === "success" &&
            Array.isArray(response.data)
          ) {
            maletas = response.data;
            siguiente = 0;
            ultimaConsulta = Date.now();
            conectado = true;
            actualizarBarra();
            actualizarContadores();
            mostrarPagina();
          } else {
            reintentar();
          }
        },
        error: reintentar,
      });
    }

    // Deja en pantalla lo ultimo que se mostro y vuelve a consultar
    function reintentar() {
      conectado = false;
      actualizarBarra();
      console.error(
        "Error consultando las maletas, se reintenta en " +
          intervalTime / 1000 +
          " segundos",
      );
      setTimeout(consultar, intervalTime);
    }

    // Agrega filas hasta llenar el alto de la ventana; la que no cabe completa pasa a la pagina siguiente
    function mostrarPagina() {
      const inicio = siguiente;
      $tbody.empty();
      while (siguiente < maletas.length) {
        const $fila = $(filaMaleta(maletas[siguiente], esOver).trim()).appendTo(
          $tbody,
        );
        const noCabe =
          Math.floor($fila[0].getBoundingClientRect().bottom) >
          window.innerHeight;
        if (noCabe && siguiente > inicio) {
          $fila.remove();
          break;
        }
        siguiente++;
      }
      setTimeout(
        siguiente >= maletas.length ? consultar : mostrarPagina,
        intervalTime,
      );
    }

    actualizarBarra();
    setInterval(actualizarBarra, 1000);
    consultar();
  }

  iniciarPantalla("#baggageTbody", "/page/index/getNoReclamadas", false);
  iniciarPantalla(
    "#baggageTbodyOverUno",
    "/page/index/getNoReclamadasOverUno",
    true,
  );
  iniciarPantalla(
    "#baggageTbodyOverDos",
    "/page/index/getNoReclamadasOverDos",
    true,
  );
  iniciarPantalla(
    "#baggageTbodyOverTres",
    "/page/index/getNoReclamadasOverTres",
    true,
  );
});
// El reclamo de maletas (#maleta_codigo) se maneja en reclamos.js

document.addEventListener("DOMContentLoaded", function () {
  var videoModal = document.getElementById("videoModal");

  // Evento que se dispara cuando el modal se está mostrando
  videoModal?.addEventListener("show.bs.modal", function () {
    startVideoStream();
  });

  // Evento que se dispara cuando el modal se cierra
  videoModal?.addEventListener("hidden.bs.modal", function () {
    stopVideoStream();
  });

  function startVideoStream() {
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
      navigator.mediaDevices
        .getUserMedia({ video: { facingMode: "environment" } })
        .then(function (stream) {
          var videoElement = document.getElementById("video");
          videoElement.srcObject = stream;
          startBarcodeReader(videoElement);
        })
        .catch(function (error) {
          console.error("Error accessing the camera: ", error);
          alert("Error accessing the camera: " + error.message);
        });
    } else {
      alert("Your browser does not support media devices.");
      return;
    }
  }

  function stopVideoStream() {
    var videoElement = document.getElementById("video");
    if (videoElement.srcObject) {
      videoElement.srcObject.getTracks().forEach((track) => track.stop());
      videoElement.srcObject = null;
    }
  }

  function startBarcodeReader(videoElement) {
    Quagga.init(
      {
        inputStream: {
          name: "Live",
          type: "LiveStream",
          target: videoElement,
        },
        decoder: {
          readers: [
            "code_128_reader",
            "ean_reader",
            "ean_8_reader",
            "code_39_reader",
            "code_39_vin_reader",
            "codabar_reader",
            "upc_reader",
            "upc_e_reader",
            "i2of5_reader",
          ],
        },
      },
      function (err) {
        if (err) {
          console.error("Error al inicializar Quagga: ", err);
          return;
        }
        Quagga.start();
      },
    );

    var lastCode = null;
    var repeatCount = 0;

    Quagga.onDetected(function (data) {
      var code = data.codeResult.code;
      if (code === lastCode) {
        repeatCount++;
        if (repeatCount >= 3) {
          // Asegura que el mismo código ha sido leído consecutivamente 3 veces
          document.getElementById("maleta_codigo").value = code; // Asignar el código al input
          // console.log("Código IATA detectado con baja tasa de error:", code);
          $("#videoModal").modal("hide"); // Cerrar el modal
          $("#maleta_codigo").change(); // Disparar el evento change para que se ejecute la lógica de la aerolínea
          Quagga.stop(); // Detener Quagga al cerrar el modal
        }
      } else {
        lastCode = code;
        repeatCount = 0;
      }
    });
    videoModal.addEventListener("hidden.bs.modal", function () {
      if (Quagga) {
        Quagga.stop(); // Asegúrate de que Quagga se detenga cuando el modal se oculte
      }
      stopVideoStream(); // Detiene el flujo de video
    });
  }
});

$(document).ready(function () {
  $("#login").on("submit", function (e) {
    e.preventDefault();
    if ($("#terms").is(":checked") == false) {
      alert("Debe aceptar los terminos y condiciones para poder continuar.");
      return false;
    }
    let data = $(this).serialize();
    $.ajax({
      url: $(this).attr("action"),
      type: $(this).attr("method"),
      data: data,
      dataType: "json",
      success: function (response) {
        if (response.status == "success") {
          window.location.href = "/page/index/reclamos";
        } else {
          Swal.fire({
            icon: "error",
            title: "Error",
            text: "Usuario o contraseña incorrectos, por favor intente nuevamente.",
          });
        }
      },
    });
  });
});
var videos = [];
$(document).ready(function () {
  $(".dropdown-toggle").dropdown();
  $(".carouselsection").carousel({
    quantity: 4,
    sizes: {
      900: 3,
      500: 1,
    },
  });

  $(".banner-video-youtube").each(function () {
    // console.log($(this).attr('data-video'));
    const datavideo = $(this).attr("data-video");
    const idvideo = $(this).attr("id");
    const playerDefaults = {
      autoplay: 0,
      autohide: 1,
      modestbranding: 0,
      rel: 0,
      showinfo: 0,
      controls: 0,
      disablekb: 1,
      enablejsapi: 0,
      iv_load_policy: 3,
    };
    const video = {
      videoId: datavideo,
      suggestedQuality: "hd1080",
    };
    videos[videos.length] = new YT.Player(idvideo, {
      videoId: datavideo,
      playerVars: playerDefaults,
      events: {
        onReady: onAutoPlay,
        onStateChange: onFinish,
      },
    });
  });

  function onAutoPlay(event) {
    event.target.playVideo();
    event.target.mute();
  }

  function onFinish(event) {
    if (event.data === 0) {
      event.target.playVideo();
    }
  }
  const tooltipTriggerList = document.querySelectorAll(
    '[data-bs-toggle="tooltip"]',
  );
  const tooltipList = [...tooltipTriggerList].map(
    (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl),
  );
});
