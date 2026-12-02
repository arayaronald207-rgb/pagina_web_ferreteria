<?php

declare(strict_types=1);

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'conexion.php';

require_once __DIR__ . '/../app/Servicios/catalogo.php';
header('Cache-Control: no-store');
$filtros = filtros_catalogo($_GET);
$busqueda = $filtros['buscar'] ?? '';
$categoria_seleccionada = $filtros['categoria'] ?? null;

$pagina_actual = 'productos';
$termino_busqueda = $busqueda;
$categorias = [];
$productos = [];
$listado = ['total' => 0, 'pagina' => 1, 'paginas' => 1];
$error_catalogo = false;
$error_categorias_navegacion = true;
$categoria_no_disponible = false;

try {
    $conexion = obtener_conexion();

    $categorias = categorias_catalogo($conexion);
    $error_categorias_navegacion = false;
    if ($categoria_seleccionada !== null && !in_array($categoria_seleccionada, array_column($categorias, 'nombre'), true)) {
        // Un enlace antiguo a una categoría oculta no debe mostrarla como filtro
        // ni ampliar accidentalmente la consulta a todo el catálogo.
        $categoria_no_disponible = true;
        $categoria_seleccionada = null;
        unset($filtros['categoria']);
    } else {
        $listado = productos_catalogo($conexion, $busqueda, $categoria_seleccionada, $filtros['pagina'] ?? 1);
        $productos = $listado['productos'];
    }
    unset($filtros['pagina']);
    if ($listado['pagina'] > 1) { $filtros['pagina'] = $listado['pagina']; }
} catch (Throwable $error) {
    error_log('No se pudo cargar el catálogo público: ' . $error->getMessage());
    $error_catalogo = true;
}

$filtros_activos = $busqueda !== '' || $categoria_seleccionada !== null;
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Consulta los productos publicados por FERRETERÍA EL CRUCE.">
    <title>Catálogo | FERRETERÍA EL CRUCE</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
    <link rel="stylesheet" href="assets/css/catalogo.css">
    <script src="assets/js/navegacion.js" defer></script>
</head>
<body class="sitio-publico">
    <a class="salto-contenido" href="#contenido">Saltar al contenido</a>

    <?php require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Vistas' . DIRECTORY_SEPARATOR . 'plantillas' . DIRECTORY_SEPARATOR . 'cabecera_publica.php'; ?>

    <main class="catalogo" id="contenido">
        <section class="catalogo__introduccion contenedor" aria-labelledby="titulo-catalogo">
            <h1 id="titulo-catalogo">Catálogo de productos</h1>
            <p>Consulta los productos publicados por la ferretería.</p>
        </section>

        <div class="contenedor">
            <?php if ($filtros_activos): ?>
                <div class="catalogo__filtros-activos" id="filtros" role="region" aria-label="Filtros aplicados">
                    <p>
                        <?php if ($categoria_seleccionada !== null): ?>
                            <span>Categoría: <strong><?= escapar_catalogo($categoria_seleccionada) ?></strong></span>
                        <?php endif; ?>
                        <?php if ($busqueda !== ''): ?>
                            <span>Búsqueda: <strong><?= escapar_catalogo($busqueda) ?></strong></span>
                        <?php endif; ?>
                    </p>
                    <a class="catalogo__limpiar" href="catalogo.php">Quitar filtros <span aria-hidden="true">×</span></a>
                </div>
            <?php endif; ?>

            <section class="catalogo__resultados" id="productos" aria-label="Resultados del catálogo" aria-live="polite">
                <?php if ($error_catalogo): ?>
                    <div class="catalogo__estado catalogo__estado--error" role="alert">
                        <h2>No pudimos cargar el catálogo</h2>
                        <p>El catálogo no está disponible en este momento. Inténtalo más tarde.</p>
                        <a class="catalogo__estado-enlace" href="#contacto">Contactar con la ferretería</a>
                    </div>
                <?php elseif ($categoria_no_disponible): ?>
                    <div class="catalogo__estado" role="status">
                        <h2>La categoría seleccionada no está disponible</h2>
                        <p>Consulta las categorías visibles o busca nuevamente en todo el catálogo.</p>
                        <a class="catalogo__estado-enlace" href="catalogo.php">Ver catálogo</a>
                    </div>
                <?php elseif ($productos === [] && $categoria_seleccionada !== null && $busqueda === ''): ?>
                    <div class="catalogo__estado">
                        <h2>No hay productos publicados en esta categoría</h2>
                        <p>La categoría «<?= escapar_catalogo($categoria_seleccionada) ?>» aún no tiene productos disponibles en el catálogo público.</p>
                        <a class="catalogo__estado-enlace" href="catalogo.php">Ver todo el catálogo</a>
                    </div>
                <?php elseif ($productos === [] && $filtros_activos): ?>
                    <div class="catalogo__estado">
                        <h2>No encontramos coincidencias</h2>
                        <p>No encontramos productos que coincidan con la búsqueda o categoría seleccionada.</p>
                        <a class="catalogo__estado-enlace" href="catalogo.php">Ver todo el catálogo</a>
                    </div>
                <?php elseif ($productos === []): ?>
                    <div class="catalogo__estado catalogo__estado--vacio">
                        <h2>Estamos preparando nuestro catálogo</h2>
                        <p>Aún no hay productos publicados. Mientras tanto, contáctanos para consultar sobre herramientas y materiales para tu proyecto.</p>
                        <a class="catalogo__estado-enlace" href="#contacto">Contactar con la ferretería</a>
                    </div>
                <?php else: ?>
                    <p class="catalogo__resumen">Mostrando <?= ($listado['pagina'] - 1) * 12 + 1 ?>–<?= min($listado['pagina'] * 12, $listado['total']) ?> de <?= $listado['total'] ?> productos</p>
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 catalogo__rejilla">
                        <?php foreach ($productos as $producto): ?>
                            <?php $ruta_imagen = ruta_imagen_producto($producto['imagen']);
                            $enlace_detalle = 'producto.php?' . http_build_query(['id' => $producto['id_producto']] + $filtros, '', '&', PHP_QUERY_RFC3986); ?>
                            <div class="col"><article class="card producto h-100">
                                <a href="<?= escapar_catalogo($enlace_detalle) ?>" class="producto__imagen<?= $ruta_imagen === null ? ' producto__imagen--vacia' : '' ?>">
                                    <?php if ($ruta_imagen !== null): ?>
                                        <img src="<?= escapar_catalogo($ruta_imagen) ?>" alt="<?= escapar_catalogo($producto['nombre']) ?>" loading="lazy">
                                    <?php else: ?>
                                        <img src="assets/images/producto_sin_imagen.svg" alt="Sin fotografía disponible" loading="lazy">
                                    <?php endif; ?>
                                </a>
                                <div class="card-body producto__contenido">
                                    <p class="producto__categoria"><?= escapar_catalogo($producto['categoria_nombre']) ?></p>
                                    <h2><a href="<?= escapar_catalogo($enlace_detalle) ?>"><?= escapar_catalogo($producto['nombre']) ?></a></h2>
                                    <p class="producto__codigo">Cód. <?= escapar_catalogo($producto['codigo']) ?></p>
                                    <?php if (is_string($producto['descripcion']) && trim($producto['descripcion']) !== ''): ?>
                                        <p class="producto__descripcion"><?= nl2br(escapar_catalogo($producto['descripcion'])) ?></p>
                                    <?php endif; ?>
                                    <div class="producto__acciones">
                                        <a class="producto__detalles" href="<?= escapar_catalogo($enlace_detalle) ?>">Ver detalles</a>
                                        <button class="solicitud-boton solicitud-boton--agregar solicitud-boton--icono" type="button" data-agregar-solicitud="<?= (int) $producto['id_producto'] ?>" aria-label="Agregar a solicitud: <?= escapar_catalogo($producto['nombre']) ?>" title="Agregar a solicitud" disabled>
                                            <svg class="solicitud-icono-bolsa" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M8 7a.5.5 0 0 1 .5.5V9H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V10H6a.5.5 0 0 1 0-1h1.5V7.5A.5.5 0 0 1 8 7"/><path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/><path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/></svg>
                                            <svg class="solicitud-icono-listo" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0"/><path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/><path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/></svg>
                                            <span>Agregar</span>
                                        </button>
                                        <a class="producto__consulta" href="<?= escapar_catalogo(whatsapp_producto($producto)) ?>" target="_blank" rel="noopener noreferrer" aria-label="Consultar por WhatsApp: <?= escapar_catalogo($producto['nombre']) ?>">
                                            <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/></svg>
                                            <span>WhatsApp</span>
                                        </a>
                                    </div>
                                </div>
                            </article></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            <noscript><p>Activa JavaScript para agregar productos a tu solicitud. Puedes seguir consultando por WhatsApp.</p></noscript>
            <?php if (!$error_catalogo && $listado['paginas'] > 1): ?>
                <nav class="catalogo__paginacion" aria-label="Paginación del catálogo">
                    <?php if ($listado['pagina'] > 1): ?>
                        <a class="catalogo__paso" rel="prev" href="<?= escapar_catalogo(url_catalogo(array_merge($filtros, ['pagina' => $listado['pagina'] - 1]))) ?>#productos">Anterior</a>
                    <?php else: ?><span class="catalogo__paso" aria-disabled="true">Anterior</span><?php endif; ?>
                    <ul class="catalogo__paginas">
                        <?php foreach (paginas_catalogo($listado['pagina'], $listado['paginas']) as $numero): ?>
                            <li>
                                <?php if ($numero === null): ?><span class="catalogo__elipsis"><span aria-hidden="true">…</span><span class="solo-lectores">Páginas intermedias</span></span>
                                <?php elseif ($numero === $listado['pagina']): ?><span class="catalogo__numero" aria-current="page" aria-label="Página <?= $numero ?>, actual"><?= $numero ?></span>
                                <?php else: ?><a class="catalogo__numero" aria-label="Página <?= $numero ?>" href="<?= escapar_catalogo(url_catalogo(array_merge($filtros, ['pagina' => $numero]))) ?>#productos"><?= $numero ?></a><?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if ($listado['pagina'] < $listado['paginas']): ?>
                        <a class="catalogo__paso" rel="next" href="<?= escapar_catalogo(url_catalogo(array_merge($filtros, ['pagina' => $listado['pagina'] + 1]))) ?>#productos">Siguiente</a>
                    <?php else: ?><span class="catalogo__paso" aria-disabled="true">Siguiente</span><?php endif; ?>
                    <p class="catalogo__pagina-actual">Página <?= $listado['pagina'] ?> de <?= $listado['paginas'] ?></p>
                </nav>
            <?php endif; ?>
        </div>
    </main>

    <?php require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Vistas' . DIRECTORY_SEPARATOR . 'plantillas' . DIRECTORY_SEPARATOR . 'pie_publico.php'; ?>
</body>
</html>
