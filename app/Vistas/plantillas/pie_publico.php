<?php

$direccion_tienda = 'San José, Pérez Zeledón, Platanares, contiguo al Supermercado El Cruce, Mollejones, Costa Rica.';
// El mapa se inserta solo al pulsar el botón; su URL queda aquí y no en el JavaScript.
$mapa_src = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3938.1804566208284!2d-83.6416675!3d9.2281516!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa153559c8ea60f%3A0x928e0d2244812430!2sFerreter%C3%ADa%20el%20Cruce!5e0!3m2!1ses!2scr!4v1794583019693!5m2!1ses!2scr';
$mapa_titulo = 'Ubicación de Ferretería El Cruce en Mollejones de Platanares, Pérez Zeledón';
?>
<footer class="pie-pagina">
    <div class="contenedor pie-pagina__interior">
        <section class="pie-pagina__contacto" id="contacto" aria-labelledby="titulo-contacto">
            <p class="pie-pagina__ceja">CONTACTO</p>
            <h2 id="titulo-contacto">FERRETERÍA EL CRUCE</h2>
            <address class="pie-pagina__dato">
                <span class="pie-pagina__etiqueta">Dirección</span>
                <p><?= htmlspecialchars($direccion_tienda, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
            </address>
            <div class="pie-pagina__dato">
                <span class="pie-pagina__etiqueta">Teléfono</span>
                <a class="pie-pagina__telefono" href="tel:+50670988980">7098-8980</a>
            </div>
            <div class="pie-pagina__acciones">
                <a class="pie-pagina__mapa-enlace" href="https://maps.app.goo.gl/S6ajUgCx18XNHuiQ8" target="_blank" rel="noopener noreferrer">
                    Cómo llegar <span aria-hidden="true">↗</span>
                </a>
                <a class="pie-pagina__whatsapp-enlace" href="https://wa.me/50670988980" target="_blank" rel="noopener noreferrer" aria-label="Escríbenos por WhatsApp, se abre en una pestaña nueva">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="#25D366" d="M12 2.2a9.8 9.8 0 0 0-8.5 14.7L2.2 22l5.3-1.3A9.8 9.8 0 1 0 12 2.2Z" />
                        <path fill="#fff" d="M8.2 7.8c.3-.4.8-.4 1.1-.1l1.1 1.5c.2.3.2.7-.1.9l-.6.5c.5.9 1.2 1.6 2.1 2.1l.5-.6c.2-.3.6-.3.9-.1l1.5 1.1c.3.2.3.8-.1 1.1l-.5.4c-.5.4-1.1.5-1.7.3-2.7-.9-4.8-3-5.7-5.7-.2-.6-.1-1.2.3-1.7l.5-.4Z" />
                    </svg>
                    <span>Escríbenos por WhatsApp</span>
                </a>
            </div>
        </section>
        <div class="mapa-ubicacion">
            <div class="mapa-ubicacion__recuadro">
                <span class="pie-pagina__etiqueta">Ubicación</span>
                <p class="mapa-ubicacion__direccion"><?= htmlspecialchars($direccion_tienda, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                <button class="mapa-ubicacion__boton" type="button"
                    data-mapa-src="<?= htmlspecialchars($mapa_src, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                    data-mapa-titulo="<?= htmlspecialchars($mapa_titulo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                    hidden>Ver mapa aquí</button>
            </div>
        </div>
    </div>
    <div class="contenedor pie-pagina__inferior">
        <a class="pie-pagina__acceso" href="iniciar_sesion.php">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <rect x="5" y="10" width="14" height="11" rx="2" />
                <path d="M8 10V7a4 4 0 0 1 8 0v3M12 15v2" />
            </svg>
            <span>Acceso al personal</span>
        </a>
    </div>
</footer>
