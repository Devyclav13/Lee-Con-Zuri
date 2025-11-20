<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $mensaje = htmlspecialchars(trim($_POST["message"]));

    $destinatario = "leeconzuri@gmail.com";
    $asunto = "📨 Nuevo mensaje desde la web de Zuri";

    $contenido = "Has recibido un nuevo mensaje:\n\n";
    $contenido .= "Nombre: $nombre\n";
    $contenido .= "Correo: $email\n\n";
    $contenido .= "Mensaje:\n$mensaje\n";

    // Cabeceras del correo
    $cabeceras = "From: web@tudominio.com\r\n"; // Usa tu dominio real
    $cabeceras .= "Reply-To: $email\r\n";
    $cabeceras .= "Content-Type: text/plain; charset=utf-8\r\n";

    // Enviar el mensaje y redirigir
    if (mail($destinatario, $asunto, $contenido, $cabeceras)) {
        header("Location: gracias.html");
      
    } else {
        echo "<h2>❌ Error al enviar el mensaje.</h2><p>Inténtalo de nuevo más tarde.</p>";
    }
} else {
    echo "<h2>⚠️ Acceso no permitido.</h2>";
}
?>
