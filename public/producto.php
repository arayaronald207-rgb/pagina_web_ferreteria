<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../app/Servicios/catalogo.php';
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD'); http_response_code(405); exit('Método no permitido.');
}
$filtros = filtros_catalogo($_GET);
$termino_busqueda = $filtros['buscar'] ?? '';
$categoria_seleccionada = $filtros['categoria'] ?? null;
$pagina_actual = 'productos';
$categorias_navegacion = [];
$error_categorias_navegacion = false;
$producto = null;
$galeria = [];
$especificaciones = [];
$error_detalle = false;
$id = null;
try { $id = validar_id_categoria($_GET['id'] ?? null); }
catch (InvalidArgumentException $error) { http_response_code(404); }
try {
    $conexion = obtener_conexion();
    $categorias_navegacion = categorias_catalogo($conexion);
    if ($categoria_seleccionada !== null && !in_array($categoria_seleccionada, array_column($categorias_navegacion, 'nombre'), true)) {
        $categoria_seleccionada = null;
        unset($filtros['categoria']);
    }
} catch (Throwable $error) {
    $error_categorias_navegacion = true;
    error_log('No se pudieron cargar las categorías del detalle.');
}
if ($id !== null) {
    try {
        $conexion = obtener_conexion();
        $producto = producto_publicado($conexion, $id);
        if ($producto === null) { http_response_code(404); }
        else {
            $galeria = galeria_producto_publico($conexion, $producto);
            $especificaciones = leer_especificaciones($producto['especificaciones'] ?? null);
        }
    } catch (Throwable $error) {
        $producto = null;
        $error_detalle = true;
        http_response_code(503);
        error_log('No se pudo consultar el detalle público del producto.');
    }
}
$titulo = $producto['nombre'] ?? ($error_detalle ? 'Producto no disponible' : 'Producto no encontrado');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar_catalogo($titulo) ?> | FERRETERÍA EL CRUCE</title>
    <?php if ($producto === null): ?><meta name="robots" content="noindex"><?php endif; ?>
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
    <link rel="stylesheet" href="assets/css/producto.css">
    <script src="assets/js/navegacion.js" defer></script>
    <script src="assets/js/producto.js" defer></script>
</head>
<body class="sitio-publico">
    <a class="salto-contenido" href="#contenido">Saltar al contenido</a>
    <?php require __DIR__ . '/../app/Vistas/plantillas/cabecera_publica.php'; ?>
    <main class="detalle contenedor" id="contenido">
        <a class="detalle__volver" href="<?= escapar_catalogo(url_catalogo($filtros)) ?>#productos">← Volver al catálogo</a>
        <?php if ($producto === null): ?>
            <section class="detalle__seccion" aria-labelledby="titulo-producto">
                <h1 id="titulo-producto"><?= escapar_catalogo($titulo) ?></h1>
                <p><?= $error_detalle ? 'No pudimos cargar el producto. Inténtalo más tarde.' : 'Este producto no está disponible en el catálogo público.' ?></p>
            </section>
        <?php else: ?>
            <article aria-labelledby="titulo-producto">
                <div class="row g-4 g-lg-5 align-items-start">
                    <div class="col-12 col-lg-6">
                        <div class="detalle__galeria" aria-label="Fotografías del producto">
                            <img class="detalle__imagen" id="imagen-principal" src="<?= escapar_catalogo($galeria[0]) ?>" alt="<?= $galeria[0] === 'assets/images/producto_sin_imagen.svg' ? '' : escapar_catalogo($producto['nombre']) . ' — fotografía 1' ?>" width="640" height="480">
                            <?php if (count($galeria) > 1): ?>
                                <div class="detalle__miniaturas" aria-label="Seleccionar fotografía">
                                    <?php foreach ($galeria as $indice => $url): ?>
                                        <a class="detalle__miniatura" href="<?= escapar_catalogo($url) ?>" data-fotografia="<?= escapar_catalogo($url) ?>" data-alternativa="<?= escapar_catalogo($producto['nombre']) ?> — fotografía <?= $indice + 1 ?>" aria-controls="imagen-principal" aria-label="Ver fotografía <?= $indice + 1 ?>"<?= $indice === 0 ? ' aria-current="true"' : '' ?>>
                                            <img src="<?= escapar_catalogo($url) ?>" alt="" width="80" height="60">
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                                <p class="solo-lectores" id="estado-galeria" role="status" aria-live="polite"></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 detalle__informacion">
                        <p class="detalle__categoria"><a href="<?= escapar_catalogo(url_catalogo(array_merge($filtros, ['categoria' => $producto['categoria_nombre']]))) ?>"><?= escapar_catalogo($producto['categoria_nombre']) ?></a></p>
                        <h1 id="titulo-producto"><?= escapar_catalogo($producto['nombre']) ?></h1>
                        <p class="detalle__codigo">Código: <strong><?= escapar_catalogo($producto['codigo']) ?></strong></p>
                        <p>Consulta con nuestro equipo sobre este producto.</p>
                        <div class="detalle__acciones">
                            <button class="solicitud-boton solicitud-boton--agregar" type="button" data-agregar-solicitud="<?= (int) $producto['id_producto'] ?>" title="Agregar a mi solicitud" disabled>
                                <svg class="solicitud-icono-carrito" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M8 7a.5.5 0 0 1 .5.5V9H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V10H6a.5.5 0 0 1 0-1h1.5V7.5A.5.5 0 0 1 8 7"/><path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/><path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/></svg>
                                <svg class="solicitud-icono-listo" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0"/><path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/><path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/></svg>
                                <span>Agregar a mi solicitud</span>
                            </button>
                            <a class="btn detalle__whatsapp" href="<?= escapar_catalogo(whatsapp_producto($producto)) ?>" target="_blank" rel="noopener noreferrer">
                                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/></svg>
                                <span>Consultar por WhatsApp</span>
                            </a>
                        </div>
                        <noscript><p>Activa JavaScript para agregar este producto a tu solicitud.</p></noscript>
                        <p class="detalle__ayuda">Se abrirá WhatsApp con el nombre y código del producto. Tú decides si envías el mensaje.</p>
                    </div>
                </div>
                <?php if (is_string($producto['descripcion']) && trim($producto['descripcion']) !== ''): ?>
                    <section class="detalle__seccion" aria-labelledby="descripcion-titulo">
                        <h2 id="descripcion-titulo">Descripción</h2>
                        <div class="detalle__descripcion"><?= escapar_catalogo($producto['descripcion']) ?></div>
                    </section>
                <?php endif; ?>
                <?php if ($especificaciones !== []): ?>
                    <section class="detalle__seccion" aria-labelledby="especificaciones-titulo">
                        <h2 id="especificaciones-titulo">Especificaciones técnicas</h2>
                        <dl class="detalle__especificaciones">
                            <?php foreach ($especificaciones as $campo => $valor): ?>
                                <div><dt><?= escapar_catalogo(CAMPOS_ESPECIFICACIONES[$campo]) ?></dt><dd><?= escapar_catalogo($valor) ?></dd></div>
                            <?php endforeach; ?>
                        </dl>
                    </section>
                <?php endif; ?>
            </article>
        <?php endif; ?>
    </main>
    <?php require __DIR__ . '/../app/Vistas/plantillas/pie_publico.php'; ?>
</body>
</html>
