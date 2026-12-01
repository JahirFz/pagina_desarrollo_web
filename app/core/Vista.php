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
            . '<span class="foto-producto__inicial" aria-hidden="true">'
            . self::e(mb_strtoupper(mb_substr(trim((string) $producto['nombre']), 0, 1, 'UTF-8'), 'UTF-8'))
            . '</span></span>';
    }
}
