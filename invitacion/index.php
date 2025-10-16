<?php
include("../bd/conexion.php");

// Evitar caché
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Si aún usas ?id=..., lo tomamos para precargar (opcional)
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Estructura base para no romper el HTML si no hay invitado precargado
$invitado = [
    'nombres' => '',
    'estado'  => '',
    'mensaje' => ''
];

// Si hay id, intentamos precargar (opcional)
if ($id > 0) {
    if ($stmt = $conn->prepare("SELECT nombres, estado, mensaje FROM cum_wilmer_david WHERE id = ? LIMIT 1")) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $invitado = $row; // precarga valores al formulario
        }
        $stmt->close();
    }
}

// Guardar cambios cuando se envía el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $nombre  = isset($_POST['txtName']) ? trim($_POST['txtName']) : '';
    $estado  = isset($_POST['asistencia']) ? $_POST['asistencia'] : '';
    $mensaje = isset($_POST['txtMensaje']) ? trim($_POST['txtMensaje']) : '';

    if ($nombre === '') {
        echo "<script>alert('Por favor, escribe tu nombre.');</script>";
    } else {
        // 1) Intentar encontrar por nombre (búsqueda exacta, case-insensitive)
        if ($stmt = $conn->prepare("SELECT id FROM cum_wilmer_david WHERE LOWER(nombres) = LOWER(?) LIMIT 1")) {
            $stmt->bind_param("s", $nombre);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($row = $res->fetch_assoc()) {
                // 2a) Si existe, actualizar su estado y mensaje
                $idEncontrado = (int)$row['id'];
                if ($stmt2 = $conn->prepare("UPDATE cum_wilmer_david SET estado = ?, mensaje = ? WHERE id = ?")) {
                    $stmt2->bind_param("ssi", $estado, $mensaje, $idEncontrado);
                    if ($stmt2->execute()) {
                        echo "<script>alert('¡Gracias, $nombre! Registramos tu respuesta.'); window.location='index.php';</script>";
                        exit;
                    } else {
                        echo "Error al actualizar: " . $conn->error;
                    }
                    $stmt2->close();
                }
            } else {
                // 2b) Si NO existe, lo insertamos
                if ($stmt3 = $conn->prepare("INSERT INTO cum_wilmer_david (nombres, estado, mensaje) VALUES (?, ?, ?)")) {
                    $stmt3->bind_param("sss", $nombre, $estado, $mensaje);
                    if ($stmt3->execute()) {
                        echo "<script>alert('¡Gracias, $nombre! Registramos tu respuesta.'); window.location='index.php';</script>";
                        exit;
                    } else {
                        echo "Error al insertar: " . $conn->error;
                    }
                    $stmt3->close();
                }
            }
            $stmt->close();
        }
    }

    // Para que el formulario conserve lo escrito tras un error
    $invitado['nombres'] = $nombre;
    $invitado['estado']  = $estado;
    $invitado['mensaje'] = $mensaje;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css?v=2">
    <title>Mi cumpleaños - Wilmer David</title>
</head>
<body>
    
    <!-- COVER / PANTALLA INICIAL (versión Arca de Noé) -->
    <div id="cover" class="cover cover-noe" aria-label="Pantalla inicial: Arca de Noé">

        <!-- Cielo / arcoíris -->
        <div class="noe-sky">
            <div class="noe-rainbow" aria-hidden="true"></div>
            <div class="noe-cloud c1"></div>
            <div class="noe-cloud c2"></div>
            <div class="noe-cloud c3"></div>
        </div>

        <!-- Centro -->
        <div class="cover-content">

            <!-- Card central -->
            <div class="cover-card">
                <div class="cover-ark">
                    <img src="../assets/img/arca-noe2.webp" alt="Arca de Noé" />
                </div>
            <h1 class="cover-title">¡Estás invitado!</h1>
                <button id="enterBtn" class="cover-btn">Toca para abrir</button>
            </div>
        </div>

        <!-- Olas al pie -->
        <div class="noe-waves">
            <img class="w1" src="../assets/img/olas-movil.webp" alt="" />
            <img class="w2" src="../assets/img/olas-tablet.webp" alt="" />
            <img class="w3" src="../assets/img/olas-desktop.webp" alt="" />
        </div>
    </div>

    <div id="app">
        <!-- Cintas de colores -->
        <div class="img-cintas">
            <img src="../assets/img/cintas.png" alt="">
        </div>

        <!-- Imagen principal -->
        <div class="img-principal">
            <img src="../assets/img/principal.webp" alt="">
        </div>

        <!-- Sección versículo -->
        <div class="verse">
            <img src="../assets/img/verse-izq.png" alt="">
            <p>Halló gracia ante<br>los ojos de Jehová<br><span>Gn 6:8</span></p>
            <img src="../assets/img/verse-der.png" alt="">
        </div>

        <!-- Sección fecha y hora -->
        <div class="img-date">
            <img src="../assets/img/date.png" alt="">
        </div>

        <!-- Sección ubicación -->
        <section class="ubication">
            <div class="ubi-btn">
                <img src="../assets/img/cuquin.png" alt="">
                <button id="open-map">UBICACIÓN</button>
            </div>
            <p>Av. América Oeste Mz. V Lte. 13<br>Urb. Natasha Alta - Trujillo<br>(Al costado del grifo Estrella de David)</p>
        </section>

        <div class="map" id="map">
            <img class="icon-close" id="close-map" src="../assets/img/close-blue.png" alt="">
            <img src="../assets/img/ubicanos.png" alt="" class="modal-title">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.9148409814125!2d-79.05050502407883!3d-8.110153581145212!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91ad3d0aaf21191b%3A0x6775c7aff5a57861!2zQ3VxdcOtbiAtIERpdmVyc2nDs24geSBtw6Fz!5e0!3m2!1sen!2spe!4v1759989297333!5m2!1sen!2spe" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <div class="foot-map"></div>
        </div>

        <!-- Sección dedicatoria -->
        <section class="asistencia">
            <div class="asistencia-btn">
                <img src="../assets/img/message.png" alt="">
                <button id="open-asis">CONFIRMA TU<br>ASISTENCIA</button>
            </div>
        </section>

        <div class="asis" id="asis">
            <img class="icon-close" id="close-asis" src="../assets/img/close-blue.png" alt="">
            <img src="../assets/img/asistencia-dedicatoria.png" alt="" class="modal-title">

            <form method="POST">
                <!-- Nombre precargado y bloqueado -->
                <input type="text" name="txtName" value="<?php echo htmlspecialchars($invitado['nombres'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Escribe tu nombre y apellido" required>

                <div class="radiobtn-container" id="radioBox">
                    <p>Confirma tu asistencia</p>
                    <label>
                        <input class="radiobtn" type="radio" name="asistencia" value="asistira" required <?php echo (($invitado['estado'] ?? '') === 'asistira') ? 'checked' : ''; ?>>
                        Sí asistiré
                    </label>
                    <label>
                        <input class="radiobtn" type="radio" name="asistencia" value="no-asistira" required <?php echo (($invitado['estado'] ?? '') === 'no-asistira') ? 'checked' : ''; ?>>
                        No podré asistir
                    </label>
                </div>

                <!-- Mensaje -->
                <textarea name="txtMensaje" placeholder="Comparte con nosotros un mensajito lleno de cariño para Wilmer David"><?php echo htmlspecialchars($invitado['mensaje'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

                <button class="ubi-btn" type="submit" name="action" value="enviar">CONFIRMAR</button>
            </form>
            <div class="foot-map"></div>
        </div>

        <!-- Imagen palomitas -->
        <div class="img-palomas">
            <img src="../assets/img/palomas-izq.png" alt="">
            <img src="../assets/img/palomas-der.png" alt="">
        </div>

        <!-- Imagenes finales -->
        <div class="img-finales">
            <div class="arca">
                <img src="../assets/img/arca-noe.png" alt="">
            </div>
            <img class="olas-1" src="../assets/img/olas-movil.png" alt="">
            <img class="olas-2" src="../assets/img/olas-tablet.png" alt="">
            <img class="olas-3" src="../assets/img/olas-desktop.png" alt="">
        </div>

        <!-- Pie de página -->
        <footer class="footer">
            <p>© 2025 Todos los derechos reservados</p>
            <p>MR Studio | Diseño & Desarrollo</p>
            <div class="footer-social">
                <a href="https://wa.link/37cpyg" target="_blank"><span class="ic--baseline-whatsapp"></span></a>
                <a href="https://www.instagram.com/mr.studio.dev/" target="_blank"><span class="mdi--instagram"></span></a>
            </div>
        </footer>
    </div>

    <!-- Botón para mutear/activar música -->
    <button id="musicToggle" class="music-btn" aria-label="Pausar música" aria-pressed="true" hidden></button>

    <!-- Audio de fondo (cambia la ruta del mp3) -->
    <audio id="bgMusic" src="../assets/audio/esto-es-una-fiesta.mp3" preload="auto" loop></audio>

    <script src="../assets/js/main.js?v=2"></script>

    <script>
    (function() {
        if (!window.location.href.includes("nocache")) {
            var sep = window.location.href.includes("?") ? "&" : "?";
            window.location.replace(window.location.href + sep + "nocache=" + new Date().getTime());
        }
    })();
    </script>

</body>
</html>