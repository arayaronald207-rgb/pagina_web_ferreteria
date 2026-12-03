<?php

$direccion_tienda = 'San José, Pérez Zeledón, Platanares, contiguo al Supermercado El Cruce, Mollejones, Costa Rica.';
$marcas_tienda = ['Holcim', 'Argos', 'Intaco', 'Durman', 'Amanco', 'Tigre', 'Eaton', 'Truper', 'Pretul', 'Yato'];
// El mapa se inserta solo al pulsar el botón; su URL queda aquí y no en el JavaScript.
$mapa_src = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3938.1804566208284!2d-83.6416675!3d9.2281516!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa153559c8ea60f%3A0x928e0d2244812430!2sFerreter%C3%ADa%20el%20Cruce!5e0!3m2!1ses!2scr!4v1794583019693!5m2!1ses!2scr';
$mapa_titulo = 'Ubicación de Ferretería El Cruce en Mollejones de Platanares, Pérez Zeledón';
?>
<footer class="pie-pagina">
    <section class="contenedor pie-pagina__contacto" id="contacto" aria-labelledby="titulo-contacto">
        <div class="pie-pagina__franja">
            <h2 id="titulo-contacto">Ferretería El Cruce</h2>
            <div class="pie-pagina__acciones">
                <a class="pie-pagina__whatsapp-enlace" href="https://wa.me/50670988980" target="_blank" rel="noopener noreferrer" aria-label="Escríbenos por WhatsApp, se abre en una pestaña nueva">
                    <svg width="17.5" height="17.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/></svg>
                    <span>Escríbenos por WhatsApp</span>
                </a>
            </div>
        </div>
        <div class="pie-pagina__interior">
            <div class="pie-pagina__columna">
                <h3 class="pie-pagina__titulo">Contacto</h3>
                <address class="pie-pagina__dato">
                    <span class="pie-pagina__etiqueta">Dirección</span>
                    <p><?= htmlspecialchars($direccion_tienda, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                </address>
                <div class="pie-pagina__dato">
                    <p>WhatsApp: 7098-8980 (mensajes y llamadas)</p>
                </div>
            </div>
            <div class="pie-pagina__columna">
                <h3 class="pie-pagina__titulo">Horario</h3>
                <dl class="pie-pagina__horario">
                    <div><dt>Lunes a viernes</dt><dd>7:00 a. m. a 5:00 p. m.</dd></div>
                    <div><dt>Sábados</dt><dd>7:00 a. m. a 12:00 mediodía</dd></div>
                    <div><dt>Domingos</dt><dd>Cerrado</dd></div>
                </dl>
            </div>
            <div class="pie-pagina__columna">
                <h3 class="pie-pagina__titulo">Marcas con las que trabajamos</h3>
                <ul class="pie-pagina__marcas">
                    <?php foreach ($marcas_tienda as $marca_tienda): ?>
                        <li><?= htmlspecialchars($marca_tienda, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="pie-pagina__mapa">
                <div class="mapa-ubicacion">
                    <div class="mapa-ubicacion__recuadro">
                        <span class="mapa-ubicacion__punto"><svg width="22" height="22" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/></svg></span>
                        <button class="mapa-ubicacion__boton" type="button"
                            data-mapa-src="<?= htmlspecialchars($mapa_src, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                            data-mapa-titulo="<?= htmlspecialchars($mapa_titulo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                            hidden>Ver mapa aquí</button>
                    </div>
                </div>
                <?php // Fuera del recuadro: al abrir el mapa se reemplaza solo el recuadro y este enlace se conserva. ?>
                <a class="pie-pagina__mapa-enlace" href="https://maps.app.goo.gl/S6ajUgCx18XNHuiQ8" target="_blank" rel="noopener noreferrer">
                    Cómo llegar <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>
    <div class="contenedor pie-pagina__inferior">
        <p class="pie-pagina__derechos">© <?= date('Y') ?> Ferretería El Cruce</p>
        <a class="pie-pagina__acceso" href="iniciar_sesion.php">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <rect x="5" y="10" width="14" height="11" rx="2" />
                <path d="M8 10V7a4 4 0 0 1 8 0v3M12 15v2" />
            </svg>
            <span>Acceso al personal</span>
        </a>
    </div>
</footer>
