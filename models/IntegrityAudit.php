<?php

class IntegrityAudit
{
    private const RUTA_PRIVADA = __DIR__ . '/../config/keys/private.pem';
    private const RUTA_PUBLICA = __DIR__ . '/../config/keys/public.pem';

    /**
     * 🔥 Genera hash estable (NORMALIZADO)
     */
    public static function generarHash(array $camposCriticos): string
    {
        $normalizados = array_map(function ($valor) {

            // Si es float o numérico, lo fijamos a formato estable
            if (is_float($valor) || is_numeric($valor)) {
                return number_format((float)$valor, 2, '.', '');
            }

            // Todo lo demás como string limpio
            return trim((string)$valor);

        }, $camposCriticos);

        $cadena = implode('|', $normalizados);

        return hash('sha256', $cadena);
    }

    /**
     * 🔐 Firma digital
     */
    public static function firmar(string $hash): string
    {
        if (!file_exists(self::RUTA_PRIVADA)) {
            die("No existe la llave privada.");
        }

        $llavePrivada = openssl_pkey_get_private('file://' . self::RUTA_PRIVADA);

        if ($llavePrivada === false) {
            die("No se pudo abrir la llave privada.");
        }

        $firma = '';

        if (!openssl_sign($hash, $firma, $llavePrivada, OPENSSL_ALGO_SHA256)) {
            die("Error al firmar los datos.");
        }

        return base64_encode($firma);
    }

    /**
     * 🔎 Verifica integridad
     */
    public static function verificar(string $hash, string $firmaBase64): bool
    {
        if (!file_exists(self::RUTA_PUBLICA)) {
            die("No existe la llave pública.");
        }

        $llavePublica = openssl_pkey_get_public('file://' . self::RUTA_PUBLICA);

        if ($llavePublica === false) {
            die("No se pudo abrir la llave pública.");
        }

        $firma = base64_decode($firmaBase64);

        $resultado = openssl_verify(
            $hash,
            $firma,
            $llavePublica,
            OPENSSL_ALGO_SHA256
        );

        return $resultado === 1;
    }

    /**
     * 🧠 Auditoría completa
     */
    public static function auditar(array $camposActuales, string $firmaGuardada): bool
    {
        $hashActual = self::generarHash($camposActuales);

        return self::verificar($hashActual, $firmaGuardada);
    }
}