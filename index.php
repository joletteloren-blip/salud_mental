<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . "/conexion.php";

if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}

$consultaConsejos = $conexion->query(
    "SELECT titulo, descripcion, categoria FROM consejos ORDER BY id_consejo"
);
$consejos = $consultaConsejos->fetchAll();

$consultaRecursos = $conexion->query(
    "SELECT nombre, descripcion, contacto FROM recursos ORDER BY id_recurso"
);
$recursos = $consultaRecursos->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mente Sana | Bienestar emocional</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header class="encabezado">
    <a href="#inicio" class="logo">Mente Sana</a>

    <nav class="barra-opciones" aria-label="Navegación principal">
        <a href="#inicio">Inicio</a>
        <a href="#informacion">Información</a>
        <a href="#emociones">Mis emociones</a>
        <a href="#consejos">Consejos</a>
        <a href="#ayuda">Ayuda</a>
    </nav>
</header>

<main>

    <section class="principal" id="inicio">
        <div class="principal-contenido">
            <p class="etiqueta">TU BIENESTAR ES IMPORTANTE</p>

            <h1>Cuida tu mente,<br>transforma tu vida.</h1>

            <p>
                Un espacio para aprender sobre salud mental,
                expresar tus emociones y descubrir la importancia
                de cuidar de ti.
            </p>

            <a href="#emociones" class="boton">
                Registrar mis emociones
            </a>
        </div>

        <div class="ilustracion">
            <img src="escuela.jpg" alt="Fotografía de nuestra escuela" class="imagen-escuela">
            <p>Respira. Descansa. Cuídate.</p>
        </div>
    </section>

    <section class="seccion" id="informacion">
        <p class="etiqueta">CONÓCETE Y CUÍDATE</p>

        <h2>¿Qué es la salud mental?</h2>

        <p class="texto-centro">
            La salud mental es parte fundamental del bienestar
            de las personas. Influye en nuestra manera de pensar,
            sentir, relacionarnos y enfrentar las situaciones
            de la vida.
        </p>

        <div class="tarjetas">
            <article class="tarjeta">
                <h3>Bienestar emocional</h3>
                <p>
                    Reconocer y expresar nuestras emociones
                    de una manera saludable.
                </p>
            </article>

            <article class="tarjeta">
                <h3>Autoestima</h3>
                <p>
                    Aprender a valorarnos, respetarnos
                    y reconocer nuestras cualidades.
                </p>
            </article>

            <article class="tarjeta">
                <h3>Manejo del estrés</h3>
                <p>
                    Identificar situaciones de tensión
                    y desarrollar hábitos saludables.
                </p>
            </article>
        </div>
    </section>

    <section class="seccion registro" id="emociones">
        <p class="etiqueta">CONOCE CÓMO TE SIENTES</p>

        <h2>Mi registro de emociones</h2>

        <p>
            Dedica un momento para reconocer cómo te sientes hoy.
        </p>

        <?php if (isset($_GET["registro"]) && $_GET["registro"] === "exito"): ?>
            <div class="exito" role="status">
                ¡Tu emoción se guardó correctamente!
            </div>
        <?php endif; ?>

        <form action="guardar.php" method="POST">
            <input
                type="hidden"
                name="token"
                value="<?php echo htmlspecialchars($_SESSION["token"], ENT_QUOTES, "UTF-8"); ?>"
            >

            <label for="emocion">¿Cómo te sientes hoy?</label>
            <select name="emocion" id="emocion" required>
                <option value="">Selecciona una emoción</option>
                <option value="Feliz">Feliz</option>
                <option value="Tranquilo/a">Tranquilo/a</option>
                <option value="Triste">Triste</option>
                <option value="Estresado/a">Estresado/a</option>
                <option value="Preocupado/a">Preocupado/a</option>
                <option value="Enojado/a">Enojado/a</option>
            </select>

            <label for="intensidad">¿Qué intensidad tiene tu emoción?</label>
            <select name="intensidad" id="intensidad" required>
                <option value="">Selecciona del 1 al 5</option>
                <option value="1">1 - Muy baja</option>
                <option value="2">2 - Baja</option>
                <option value="3">3 - Moderada</option>
                <option value="4">4 - Alta</option>
                <option value="5">5 - Muy alta</option>
            </select>

            <button type="submit" class="boton">
                Guardar mi registro
            </button>
        </form>

        <p class="nota">
            El registro es anónimo; no te preocupes por tu información.
        </p>
    </section>

    <section class="seccion" id="consejos">
        <p class="etiqueta">PEQUEÑOS HÁBITOS, GRANDES CAMBIOS</p>

        <h2>Consejos para cuidar tu salud mental</h2>

        <div class="tarjetas">
            <?php if (!empty($consejos)): ?>
                <?php foreach ($consejos as $consejo): ?>
                    <article class="tarjeta">
                        <h3><?php echo htmlspecialchars($consejo["titulo"], ENT_QUOTES, "UTF-8"); ?></h3>
                        <p><?php echo htmlspecialchars($consejo["descripcion"], ENT_QUOTES, "UTF-8"); ?></p>
                        <small><?php echo htmlspecialchars($consejo["categoria"], ENT_QUOTES, "UTF-8"); ?></small>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay consejos registrados por el momento.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="seccion ayuda" id="ayuda">
        <p class="etiqueta">NO ESTÁS SOLO/A</p>

        <h2>¿Dónde puedo encontrar ayuda?</h2>

        <p>
            Pedir ayuda es un acto de valentía.
            Si estás pasando por una situación difícil,
            puedes acercarte a profesionales de salud mental.
        </p>

        <div class="tarjetas">
            <?php if (!empty($recursos)): ?>
                <?php foreach ($recursos as $recurso): ?>
                    <article class="tarjeta">
                        <h3><?php echo htmlspecialchars($recurso["nombre"], ENT_QUOTES, "UTF-8"); ?></h3>
                        <p><?php echo htmlspecialchars($recurso["descripcion"], ENT_QUOTES, "UTF-8"); ?></p>
                        <small><?php echo htmlspecialchars($recurso["contacto"], ENT_QUOTES, "UTF-8"); ?></small>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay recursos registrados por el momento.</p>
            <?php endif; ?>
        </div>

        <p class="nota">
            Proyecto elaborado por Alumnas del 502.
        </p>
    </section>

</main>

<footer>
    <h3>Mente Sana</h3>
    <p>Promoviendo el cuidado y bienestar emocional.</p>
    <p>Proyecto escolar PAEC</p>
    <p>&copy; 2026 Mente Sana</p>
</footer>

</body>
</html>