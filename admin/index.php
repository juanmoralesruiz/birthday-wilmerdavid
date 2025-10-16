<?php

include("../bd/conexion.php");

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
  <link rel="stylesheet" href="../assets/css/admin.css?v=2">
  <!-- <link rel="shortcut icon" href="../assets/icons/ico_jp.ico" type="image/x-icon"> -->
  <title>¡Nos casamos! N&D</title>
</head>
<body>
  <div class="container">
    <h1>Panel de Administración</h1>
    <h2>Invitados</h2>

    <div class="filters">
      <input type="text" placeholder="🔍 Buscar" id="buscar" onkeyup="filtrar()">
      <select id="estadoFiltro" onchange="filtrar()">
        <option value="">Estado</option>
        <?php
        $sql2 = "SELECT COUNT(*) AS cantidad FROM cum_wilmer_david WHERE estado = 'asistira'";
        $result2 = $conn->query($sql2);

        if ($result2) {
          $row1 = $result2->fetch_assoc();
          echo "<option value=\"asistira\">Asistirá (" . $row1['cantidad'] . ")</option>";
        }


        $sql3 = "SELECT COUNT(*) AS cantidad FROM cum_wilmer_david WHERE estado = 'pendiente'";
        $result3 = $conn->query($sql3);

        if ($result3) {
          $row2 = $result3->fetch_assoc();
          echo "<option value=\"pendiente\">Pendiente (" . $row2['cantidad'] . ")</option>";
        }

        $sql4 = "SELECT COUNT(*) AS cantidad FROM cum_wilmer_david WHERE estado = 'no-asistira'";
        $result4 = $conn->query($sql4);

        if ($result4) {
          $row3 = $result4->fetch_assoc();
          echo "<option value=\"no-asistira\">No asistirá (" . $row3['cantidad'] . ")</option>";
        }
        ?>
      </select>
    </div>

    <!-- MOBILE FIRST: CARDS -->
    <div class="cards-container" id="cardsContainer">
      <?php
      $sql = "SELECT * FROM cum_wilmer_david 
        ORDER BY 
          (telefono IS NULL OR telefono = '') ASC,
          nombres ASC";

      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $estadoTexto = "";
          $claseEstado = "";
          if ($row["estado"] == "asistira") {
            $estadoTexto = "Asistirá";
            $claseEstado = "asistira";
          } elseif ($row["estado"] == "pendiente") {
            $estadoTexto = "Pendiente";
            $claseEstado = "pendiente";
          } else {
            $estadoTexto = "No asistirá";
            $claseEstado = "no-asistira";
          }

          $linkPersonal = "https://wilmerdavid2.site/?id=" . $row['id'];

          // Armar mensaje con saltos de línea "\n"
          $mensaje = "Nuestro amado Wilmer David cumple 2 años! ✨\n".
            "Nuestro deseo es que estés presente en este día tan especial para nosotros y juntos celebrar y agradecer a Dios por su vida.\n".
            "Te esperamos para pasar un hermoso tiempo\n".
            "IMPORTANTE  Confirmar asistencia en el siguiente link 🙌🏽\n".
            $linkPersonal."\n";

          // Codificar para WhatsApp con rawurlencode (mejor que urlencode)
          $mensaje = rawurlencode($mensaje);

          // Link final de WhatsApp
          $linkWhatsapp = "https://wa.me/51{$row['telefono']}?text=$mensaje";


          echo "<div class='card' data-nombre='".strtolower($row['nombres'])."' data-estado='$claseEstado'>
                  <p><strong>Nombre:</strong> {$row['nombres']}</p>
                  <p><strong>Teléfono:</strong> {$row['telefono']}</p>
                  <p><strong>Estado:</strong> <span class='badge $claseEstado'>$estadoTexto</span></p>
                  ".(!empty($row['telefono']) ? "<button class='btn-enviar' onclick=\"window.open('$linkWhatsapp','_blank')\">Enviar invitación</button>" : "<button class='btn-enviar disabled' disabled>Sin número</button>")."
                </div>";
        }
      } else {
        echo "<p>No hay invitados registrados</p>";
      }
      ?>
    </div>

    <!-- DESKTOP: TABLA -->
    <table id="tablaInvitados">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Teléfono</th>
          <th>Estado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT * FROM cum_wilmer_david 
                        ORDER BY 
                          (telefono IS NULL OR telefono = '') ASC,
                          nombres ASC");
        if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            $estadoTexto = "";
            $claseEstado = "";

            if ($row["estado"] == "asistira") {
              $estadoTexto = "Asistirá";
              $claseEstado = "asistira";
            } elseif ($row["estado"] == "pendiente") {
              $estadoTexto = "Pendiente";
              $claseEstado = "pendiente";
            } else {
              $estadoTexto = "No asistirá";
              $claseEstado = "no-asistira";
            }

            $linkPersonal = "https://wilmerdavid2.site/?id=" . $row['id'];

            // Armar mensaje con saltos de línea "\n"
            $mensaje = "Nuestro amado Wilmer David cumple 2 años! ✨\n".
            "Nuestro deseo es que estés presente en este día tan especial para nosotros y juntos celebrar y agradecer a Dios por su vida.\n".
            "Te esperamos para pasar un hermoso tiempo\n".
            "IMPORTANTE  Confirmar asistencia en el siguiente link 🙌🏽\n".
            $linkPersonal."\n";

            // Codificar para WhatsApp con rawurlencode (mejor que urlencode)
            $mensaje = rawurlencode($mensaje);

            // Link final de WhatsApp
            $linkWhatsapp = "https://wa.me/51{$row['telefono']}?text=$mensaje";


            echo "<tr data-nombre='".strtolower($row['nombres'])."' data-estado='$claseEstado'>
                    <td>{$row['nombres']}</td>
                    <td>{$row['telefono']}</td>
                    <td><span class='badge $claseEstado'>$estadoTexto</span></td>
                    <td>
                      ".(!empty($row['telefono']) 
                      ? "<button class='btn-enviar' onclick=\"window.open('$linkWhatsapp','_blank')\">Enviar</button>" 
                      : "<button class='btn-enviar disabled' disabled>Sin número</button>"
                      )."
                    </td>

                  </tr>";
          }
        }
        ?>
      </tbody>
    </table>
  </div>

  <script src="../assets/js/admin.js?v=2"></script>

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