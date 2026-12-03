(() => {
    'use strict';
    const formulario = document.getElementById('registro-solicitud');
    if (!formulario) return;
    const nombre = formulario.elements.cliente_nombre;
    const telefono = formulario.elements.cliente_whatsapp;
    const boton = document.getElementById('registro-enviar');
    const error = document.getElementById('registro-error');
    const estado = document.getElementById('registro-estado');
    let enviando = false, registrada = false;
    const textoBoton = boton.textContent;
    const ocuparBoton = ocupado => {
        boton.disabled = ocupado;
        boton.textContent = ocupado ? 'Enviando…' : textoBoton;
        boton.classList.toggle('solicitud-boton--enviando', ocupado);
    };
    const validar = () => {
        nombre.setCustomValidity(/\p{L}.*\s+\p{L}/u.test(nombre.value.trim()) ? '' : 'Escribe tu nombre y apellidos.');
        // PHP admite espacios ASCII alrededor; otros separadores Unicode se rechazan.
        const numero = telefono.value.replace(/^ +| +$/g, '');
        const digitos = numero.replace(/\D/g, '');
        telefono.setCustomValidity(telefono.value.length <= 25 && !/[\x00-\x1F\x7F\u2028\u2029]/.test(telefono.value)
            && /^\+?[1-9][0-9 ()-]*$/.test(numero) && digitos.length >= 8 && digitos.length <= 15
            ? '' : 'Escribe un WhatsApp de 8 a 15 dígitos, sin cero inicial. Para números internacionales, incluye el indicativo del país.');
    };
    nombre.addEventListener('input', validar);
    telefono.addEventListener('input', validar);
    boton.addEventListener('click', validar);
    formulario.addEventListener('submit', async evento => {
        evento.preventDefault();
        validar();
        if (enviando || registrada || !formulario.reportValidity()) return;
        enviando = true;
        ocuparBoton(true);
        error.hidden = true;
        estado.textContent = 'Registrando la solicitud. Espera la confirmación antes de volver a enviarla.';
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 20000);
        try {
            const respuesta = await fetch(formulario.action, {
                method: 'POST', credentials: 'same-origin', signal: controller.signal,
                body: new URLSearchParams(new FormData(formulario))
            });
            const pagina = new DOMParser().parseFromString(await respuesta.text(), 'text/html');
            const destino = new URL(respuesta.url);
            if (respuesta.ok && pagina.getElementById('solicitud-confirmada')
                && destino.origin === location.origin && destino.pathname === new URL(formulario.action).pathname) {
                // El GET de confirmación es repetible y no vuelve a registrar la solicitud.
                // El botón queda en «Enviando…» hasta cambiar de página.
                registrada = true;
                enviando = false;
                location.assign(destino.href);
                return;
            }
            error.textContent = pagina.getElementById('registro-error')?.textContent.trim()
                || 'No pudimos completar el registro. Tu lista y tus datos se conservan; inténtalo nuevamente.';
        } catch (_) {
            error.textContent = 'No recibimos la confirmación del servidor. Tu lista y tus datos se conservan. Reintenta desde este formulario: si ya se registró, recuperarás la misma confirmación.';
        } finally {
            clearTimeout(timer);
            enviando = false;
            if (!registrada) {
                ocuparBoton(false);
                estado.textContent = '';
            }
        }
        error.hidden = false;
        error.focus();
    });
    window.addEventListener('beforeunload', evento => {
        if (enviando) { evento.preventDefault(); evento.returnValue = ''; }
    });
    window.addEventListener('pageshow', evento => {
        if (evento.persisted && (enviando || registrada)) {
            enviando = false; registrada = false; ocuparBoton(false);
            estado.textContent = '';
        }
    });
})();
