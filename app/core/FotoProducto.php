<?php

class FotoProducto
{
    public static function guardar(?array $archivo): ?string
    {
        if ($archivo === null || ($archivo['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($archivo['error'] ?? null) !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('No se pudo subir la foto. Selecciona un archivo JPG, PNG o WebP de máximo 2 MB.');
        }
        $temporal = $archivo['tmp_name'] ?? null;
        if (!is_string($temporal) || !is_uploaded_file($temporal)) {
            throw new InvalidArgumentException('La foto recibida no es válida.');
        }
        if (filesize($temporal) > 2 * 1024 * 1024) {
            throw new InvalidArgumentException('La foto debe pesar como máximo 2 MB.');
        }
        $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporal);
        $dimensiones = @getimagesize($temporal);
        if (!isset($tipos[$mime]) || !$dimensiones || ($dimensiones['mime'] ?? '') !== $mime
            || $dimensiones[0] > 6000 || $dimensiones[1] > 6000) {
            throw new InvalidArgumentException('Usa una foto JPG, PNG o WebP válida de hasta 6000 × 6000 píxeles.');
        }
        $ruta = 'uploads/productos/' . bin2hex(random_bytes(16)) . '.' . $tipos[$mime];
        if (!move_uploaded_file($temporal, __DIR__ . '/../../public/' . $ruta)) {
            throw new RuntimeException('No se pudo guardar la foto.');
        }
        return $ruta;
    }

    public static function eliminar(?string $ruta): void
    {
        if ($ruta !== null && preg_match('~^uploads/productos/[a-f0-9]{32}\.(jpg|png|webp)$~D', $ruta)) {
            $archivo = __DIR__ . '/../../public/' . $ruta;
            if (is_file($archivo)) {
                @unlink($archivo);
            }
        }
    }
}
