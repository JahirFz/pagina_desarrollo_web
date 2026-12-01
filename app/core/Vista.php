<?php

/**
 * Pequeñas utilidades de presentación compartidas por las vistas de la tienda.
 */
class Vista
{
    public static function e(?string $texto): string
    {
        return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
    }

    /** Precio con centavos en superíndice, al estilo de las tiendas en línea. */
    public static function precio(float $precio, string $clase = 'precio'): string
    {
        [$entero, $centavos] = explode('.', number_format($precio, 2, '.', ','));
        $texto = '$' . number_format($precio, 2);

        return '<p class="' . self::e($clase) . '">'
            . '<span class="sr-only">' . self::e($texto) . '</span>'
            . '<span aria-hidden="true"><span class="precio__moneda">$</span>'
            . self::e($entero) . '<sup class="precio__centavos">' . self::e($centavos) . '</sup></span>'
            . '</p>';
    }

    /** Foto del producto o un marcador neutro cuando aún no tiene foto. */
    public static function fotoProducto(array $producto, string $baseUrl, string $clase = ''): string
    {
        if (!empty($producto['imagen'])) {
            return '<img class="' . self::e(trim('foto-producto ' . $clase)) . '" src="' . $baseUrl . '/'
                . self::e($producto['imagen']) . '" alt="' . self::e($producto['nombre']) . '"'
                . ' width="400" height="400" loading="lazy" decoding="async">';
        }

        return '<span class="' . self::e(trim('foto-producto foto-producto--vacia ' . $clase)) . '" role="img" aria-label="'
            . self::e($producto['nombre']) . ' (sin foto)">'
            . '<svg viewBox="0 0 48 48" width="48" height="48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
            . '<rect x="11" y="6" width="28" height="36" rx="3"/><path d="M11 13h-3M11 21h-3M11 29h-3M11 37h-3M18 15h14M18 22h14M18 29h9"/></svg>'
            . '</span>';
    }
}
