<?php

declare(strict_types=1);

// Devuelve los dígitos internacionales para wa.me, o null si el formato no es válido.
// No comprueba la existencia del número ni su registro en WhatsApp.
function normalizar_whatsapp_solicitud(mixed $telefono): ?string
{
    if (!is_string($telefono) || strlen($telefono) > 25 || preg_match('/[\x00-\x1F\x7F]/', $telefono)) {
        return null;
    }
    $telefono = trim($telefono);
    if (!preg_match('/\A\+?[1-9][0-9 ()-]*\z/', $telefono)) { return null; }
    $numero = preg_replace('/[^0-9]/', '', $telefono);
    if (strlen($numero) < 8 || strlen($numero) > 15) { return null; }
    // Conserva la interpretación local existente; con + el indicativo es explícito.
    if (strlen($numero) === 8 && !str_starts_with($telefono, '+')) { $numero = '506' . $numero; }
    return $numero;
}
