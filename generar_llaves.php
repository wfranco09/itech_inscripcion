<?php
/**
 * Ejecutar este script UNA SOLA VEZ antes de usar el sistema.
 * Genera el par de llaves RSA usadas para FIRMAR los datos sensibles
 * del perfil laboral (OpenSSL) y luego AUDITAR su integridad.
 */

$rutaCarpeta = __DIR__ . '/config/keys';
if (!is_dir($rutaCarpeta)) {
    mkdir($rutaCarpeta, 0755, true);
}

if (file_exists($rutaCarpeta . '/private.pem') && file_exists($rutaCarpeta . '/public.pem')) {
    die('Las llaves ya existen en /config/keys/. Elimínalas manualmente si deseas regenerarlas.');
}

/**
 * En Windows (XAMPP), openssl_pkey_new() suele devolver false porque
 * no logra encontrar el archivo openssl.cnf. Probamos las rutas típicas.
 */
$posiblesRutasCnf = [
    'C:/xampp/apache/conf/openssl.cnf',
    'C:/xampp/php/extras/openssl/openssl.cnf',
    'C:/xampp/php/extras/ssl/openssl.cnf',
    'C:/xampp/apache/bin/openssl.cnf'
];

$rutaCnf = null;
foreach ($posiblesRutasCnf as $ruta) {
    if (file_exists($ruta)) {
        $rutaCnf = $ruta;
        break;
    }
}

$config = ['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA];
if ($rutaCnf !== null) {
    $config['config'] = $rutaCnf;
}

$recurso = openssl_pkey_new($config);

if ($recurso === false) {
    $detalleError = '';
    while (($err = openssl_error_string()) !== false) {
        $detalleError .= $err . "\n";
    }
    $mensaje = 'Error generando las llaves.<br>';
    if ($rutaCnf === null) {
        $mensaje .= 'No se encontró openssl.cnf en las rutas típicas de XAMPP. Busca el archivo '
                  . '"openssl.cnf" en tu instalación y agrega su ruta al arreglo $posiblesRutasCnf.<br>';
    } else {
        $mensaje .= 'Se usó el archivo de configuración: ' . htmlspecialchars($rutaCnf) . '<br>';
    }
    $mensaje .= 'Detalle técnico: <pre>' . htmlspecialchars($detalleError ?: '(sin detalles)') . '</pre>';
    die($mensaje);
}

if (!openssl_pkey_export($recurso, $llavePrivada, null, $config)) {

    echo "<pre>";
    while (($err = openssl_error_string()) !== false) {
        echo $err . PHP_EOL;
    }
    die("</pre>");

}

$detalles = openssl_pkey_get_details($recurso);

echo "<pre>";
echo "Longitud privada: " . strlen($llavePrivada) . PHP_EOL;
echo "Longitud pública: " . strlen($detalles['key']) . PHP_EOL;
echo "</pre>";

$llavePublica = $detalles['key'];

file_put_contents($rutaCarpeta . '/private.pem', $llavePrivada);
file_put_contents($rutaCarpeta . '/public.pem', $llavePublica);

echo "Llaves RSA generadas correctamente en /config/keys/. Ya puedes usar el sistema.";