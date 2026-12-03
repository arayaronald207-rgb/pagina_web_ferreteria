<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/conexion.php';
require_once dirname(__DIR__) . '/app/Servicios/catalogo.php';
header('Cache-Control: no-store');

$pagina_actual = 'inicio';
$termino_busqueda = '';
$categorias_portada = [];
$categorias_navegacion = [];
$error_categorias_portada = false;

try {
    // Solo nombres registrados: no se publican conteos ni datos de inventario.
    $categorias_navegacion = categorias_catalogo(obtener_conexion());
    $categorias_portada = array_slice($categorias_navegacion, 0, 6);
} catch (Throwable $error) {
    error_log('No se pudieron cargar las categorías de la portada. Código: ' . $error->getCode());
    $error_categorias_portada = true;
}
$error_categorias_navegacion = $error_categorias_portada;

// Ejemplos por nombre exacto; una categoría sin entrada se muestra sin esta línea.
$ejemplos_categorias = [
    'Agrícola y jardín' => 'Machetes, motoguadaña, bomba para fumigar',
    'Construcción' => 'Cemento, varilla, block',
    'Electricidad' => 'Cable, breakers, tomacorrientes',
    'Fontanería' => 'Tubo PVC, llave de paso, ducha eléctrica',
    'Herramientas eléctricas' => 'Taladros, esmeriladoras, sierras',
    'Herramientas manuales' => 'Martillos, alicates, destornilladores',
    'Pinturas y accesorios' => 'Pintura, brochas, rodillos',
];

$pasos_proforma = [
    ['Elige tus productos', 'Agrega los productos que necesitas, con sus cantidades.'],
    ['Envía tu solicitud', 'Deja tu nombre, WhatsApp y correo.'],
    ['Te respondemos', 'Te enviamos la proforma con precio y disponibilidad.'],
];

function escapar_portada(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ferretería El Cruce en Mollejones de Platanares, Pérez Zeledón. Explora nuestro catálogo y consulta por WhatsApp sobre herramientas y materiales para tu proyecto.">
    <title>FERRETERÍA EL CRUCE</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
    <link rel="stylesheet" href="assets/css/portada.css">
    <script src="assets/js/navegacion.js" defer></script>
</head>
<body class="sitio-publico">
    <a class="salto-contenido" href="#contenido">Saltar al contenido</a>

    <?php require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Vistas' . DIRECTORY_SEPARATOR . 'plantillas' . DIRECTORY_SEPARATOR . 'cabecera_publica.php'; ?>

    <main id="contenido">
        <section class="portada-principal" id="inicio" aria-labelledby="titulo-principal">
            <div class="portada-principal__interior contenedor">
                <div class="portada-principal__contenido">
                    <h1 id="titulo-principal">Materiales y herramientas en Mollejones de Platanares</h1>
                    <p class="portada-principal__descripcion">Revisa el catálogo, arma tu lista y envíanos una solicitud de proforma. La preparamos y te la hacemos llegar.</p>
                    <div class="portada-acciones">
                        <a class="boton boton--principal" href="catalogo.php">Ver catálogo <span aria-hidden="true">→</span></a>
                        <a class="boton portada-boton-contorno" href="mi_solicitud.php">Mi solicitud</a>
                    </div>
                </div>
                <figure class="portada-local">
                    <img src="assets/images/portada_ferre.jpeg"
                         alt="Interior de Ferretería El Cruce con exhibición de herramientas y materiales"
                         width="1280" height="591"
                         loading="eager" fetchpriority="high" decoding="async">
                    <figcaption><a href="#contacto">Nuestro local en Mollejones · Lunes a viernes de 7:00 a. m. a 5:00 p. m. · Sábados hasta mediodía</a></figcaption>
                </figure>
            </div>
        </section>

        <section class="portada-datos" aria-label="Datos de la ferretería">
            <ul class="portada-datos__lista contenedor">
                <li class="portada-datos__dato">
                    <strong class="portada-datos__titulo">Negocio familiar</strong>
                    <span class="portada-datos__texto">Más de 20 años en Mollejones</span>
                </li>
                <li class="portada-datos__dato">
                    <strong class="portada-datos__titulo">Entregas a domicilio</strong>
                    <span class="portada-datos__texto">Material pesado en Pérez Zeledón</span>
                </li>
                <li class="portada-datos__dato">
                    <strong class="portada-datos__titulo">Atención por WhatsApp</strong>
                    <span class="portada-datos__texto">Mensajes y llamadas al 7098-8980</span>
                </li>
            </ul>
        </section>

        <section class="portada-categorias contenedor" aria-labelledby="titulo-categorias" id="categorias-destacadas">
            <div class="portada-seccion-cabecera" data-revelar>
                <div>
                    <h2 id="titulo-categorias">Explora por categoría</h2>
                    <p>Materiales y herramientas para la casa, la obra y la finca.</p>
                </div>
                <a class="portada-enlace" href="catalogo.php">Ver catálogo completo <span aria-hidden="true">→</span></a>
            </div>
            <?php if ($error_categorias_portada || $categorias_portada === []): ?>
                <div class="portada-vacio" data-revelar<?= $error_categorias_portada ? ' role="alert"' : '' ?>>
                    <div>
                        <h3><?= $error_categorias_portada ? 'No pudimos cargar las categorías' : 'Estamos organizando nuestras categorías' ?></h3>
                        <p><?= $error_categorias_portada ? 'Inténtalo más tarde. Encontrarás nuestros datos de contacto al pie de esta página.' : 'Pronto podrás explorar aquí las categorías de nuestro catálogo.' ?></p>
                    </div>
                </div>
            <?php else: ?>
                <div class="portada-categorias__rejilla">
                    <?php foreach ($categorias_portada as $categoria_portada): ?>
                        <?php $ejemplos = $ejemplos_categorias[$categoria_portada['nombre']] ?? null; ?>
                        <a class="categoria-destacada" data-revelar href="catalogo.php?categoria=<?= rawurlencode($categoria_portada['nombre']) ?>#productos">
                            <span class="categoria-destacada__visual" aria-hidden="true"></span>
                            <div class="categoria-destacada__contenido">
                                <span class="categoria-destacada__etiqueta">Explora el catálogo</span>
                                <h3><?= escapar_portada($categoria_portada['nombre']) ?></h3>
                                <?php if ($ejemplos !== null): ?>
                                    <p class="categoria-destacada__ejemplos"><?= escapar_portada($ejemplos) ?></p>
                                <?php endif; ?>
                                <span class="categoria-destacada__accion">Ver productos</span>
                            </div>
                            <span class="categoria-destacada__flecha" aria-hidden="true"><span>→</span></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="portada-pasos" aria-labelledby="titulo-pasos">
            <div class="contenedor">
                <h2 class="portada-pasos__titulo" id="titulo-pasos">¿Cómo funciona?</h2>
                <p class="portada-pasos__descripcion">Pide tu proforma sin salir de casa, en tres pasos.</p>
                <ol class="portada-pasos__lista" role="list">
                    <?php foreach ($pasos_proforma as $indice => [$titulo_paso, $texto_paso]): ?>
                        <li class="portada-paso">
                            <span class="portada-paso__numero"><?= $indice + 1 ?></span>
                            <div>
                                <h3 class="portada-paso__titulo"><?= escapar_portada($titulo_paso) ?></h3>
                                <p class="portada-paso__texto"><?= escapar_portada($texto_paso) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <ul class="portada-pasos__notas" role="list">
                    <?php foreach (['Sin crear cuenta', 'Sin pagos en línea', 'Respuesta por WhatsApp'] as $nota_proforma): ?>
                        <li class="portada-pasos__nota">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/></svg>
                            <span><?= escapar_portada($nota_proforma) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    </main>

    <?php require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Vistas' . DIRECTORY_SEPARATOR . 'plantillas' . DIRECTORY_SEPARATOR . 'pie_publico.php'; ?>
</body>
</html>
