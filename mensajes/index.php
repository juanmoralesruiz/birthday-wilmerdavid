<?php

include("../bd/conexion.php");

// 🔹 Consulta
$sql = "SELECT nombres, mensaje FROM cum_wilmer_david WHERE mensaje IS NOT NULL AND mensaje <> '' ORDER BY id ASC";
$result = $conn->query($sql);

// Evitar que el navegador guarde caché
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/message.css?v=2">
    <link rel="shortcut icon" href="../assets/icons/ico_jp.ico" type="image/x-icon">
    <title>Mi cumpleaños - Wilmer David</title>
</head>
<body>

    <div class="img-cintas">
        <img src="../assets/img/cintas.png" alt="">
    </div>

    <header>
        <img src="../assets/img/name.png" alt="">
        <p>Estas son las palabras y buenos deseos de las personas que te quieren</p>
    </header>
    
    <section class="mensajes-container">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="mensaje-card">';
                echo '<div class="mensaje-nombre">' . htmlspecialchars($row["nombres"]) . '</div>';
                echo '<div class="mensaje-texto">' . htmlspecialchars($row["mensaje"]) . '</div>';
                echo '</div>';
            }
        } else {
            echo "<p>No hay mensajes todavía. 💌</p>";
        }
        $conn->close();
        ?>
    </section>
    
    <footer>"Halló gracia ante los ojos de Jehová"<br>Génesis 6:8</footer>

    <!-- Forzar URL única para evitar caché pegado -->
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
