<?php
// Cabecera común de todas las páginas. Cada vista la incluye al principio
// y así no tengo que repetir el menú ni el <head> en cada archivo.

// Si por lo que sea no hay sesión iniciada la arranco, para poder
// comprobar más adelante si el usuario ha hecho login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo ?? 'GymFit Pro'); ?> | GymFit Pro</title>
    <!-- Cargo la fuente Inter desde Google Fonts, que es la que usé en el prototipo de Figma.
         Los dos preconnect hacen que el navegador se conecte antes a los servidores de Google
         y la fuente tarde menos en aparecer. El enlace lo saqué de la propia página de la fuente,
         https://fonts.google.com/specimen/Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap">

    <!-- Librería de iconos Font Awesome, la versión gratuita cargada desde el CDN de jsDelivr.
         Cómo se instala viene en https://docs.fontawesome.com/web/setup/get-started -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css">

    <!-- Mi hoja de estilos, la misma para todas las páginas. La pongo después de la fuente
         para poder usarla dentro -->
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
    <header class="cabecera">
        <a href="index.php?pagina=inicio" class="logo">Gym<span>Fit</span> Pro</a>

        <nav class="menu-principal">
            <a href="index.php?pagina=inicio">Inicio</a>
            <a href="index.php?pagina=actividades">Actividades</a>
            <a href="index.php?pagina=ejercicios">Guía de ejercicios</a>
            <a href="index.php?pagina=guia_estilo">Guía de estilo</a>

            <?php // El final del menú cambia según si hay alguien conectado y según su rol ?>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <?php if ($_SESSION['usuario_rol'] === 'admin'): ?>
                    <a href="index.php?pagina=admin">Panel admin</a>
                <?php else: ?>
                    <a href="index.php?pagina=panel">Mi panel</a>
                <?php endif; ?>
                <a href="index.php?pagina=logout" class="enlace-boton">Cerrar sesión</a>
            <?php else: ?>
                <a href="index.php?pagina=login" class="enlace-boton">Entrar</a>
                <a href="index.php?pagina=registro" class="enlace-boton-destacado">Registrarse</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php
    // Mensajes de aviso. Cuando un controlador termina (por ejemplo al registrarse)
    // deja un mensaje en la sesión antes de redirigir. Aquí lo enseño y lo borro
    // en el momento con unset(), para que no vuelva a salir al recargar la página.
    if (isset($_SESSION['mensaje'])):
        $tipoMensaje = $_SESSION['mensaje_tipo'] ?? 'exito';
    ?>
        <div class="mensaje mensaje-<?php echo htmlspecialchars($tipoMensaje); ?>">
            <?php echo htmlspecialchars($_SESSION['mensaje']); ?>
        </div>
    <?php
        unset($_SESSION['mensaje']);
        unset($_SESSION['mensaje_tipo']);
    endif;
    ?>

    <main class="contenido">
