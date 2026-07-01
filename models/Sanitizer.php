<?php
/**
 * Clase Sanitizer
 * Sanitización / limpieza de datos.
 */

class Sanitizer
{

    public static function texto(string $valor): string
    {
        return htmlspecialchars(strip_tags(trim($valor)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Convierte a Tipo Título.
     */
    public static function tituloCapitalizado(string $valor): string
    {
        $limpio = self::texto($valor);

        return mb_convert_case(
            mb_strtolower($limpio, 'UTF-8'),
            MB_CASE_TITLE,
            'UTF-8'
        );
    }

    public static function email(string $valor): string
    {
        return filter_var(trim($valor), FILTER_SANITIZE_EMAIL);
    }

    public static function numero(string $valor): string
    {
        return preg_replace('/[^0-9+\-\s]/', '', trim($valor));
    }

    public static function entero($valor): int
    {
        return (int) filter_var($valor, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * FIX IMPORTANTE: SIEMPRE 2 DECIMALES (ESTO ARREGLA LA FIRMA)
     */
    public static function decimal($valor): string
    {
        return number_format((float)$valor, 2, '.', '');
    }

    /**
     * FIX IMPORTANTE: FECHA NORMALIZADA (SIN HORAS NI VARIACIONES)
     */
    public static function fecha($valor): string
    {
        return date('Y-m-d', strtotime(trim($valor)));
    }

    /**
     * Sanitiza todo el formulario.
     */
    public static function sanitizarColaborador(array $datos): array
    {

        return [

            // Colaborador
            'num_identidad'   => self::texto($datos['num_identidad'] ?? ''),
            'nombre'          => self::tituloCapitalizado($datos['nombre'] ?? ''),
            'apellido'        => self::tituloCapitalizado($datos['apellido'] ?? ''),
            'edad'            => self::entero($datos['edad'] ?? 0),
            'tipo_sangre'     => self::texto($datos['tipo_sangre'] ?? ''),
            'sexo'            => self::texto($datos['sexo'] ?? ''),
            'nacionalidad'    => self::tituloCapitalizado($datos['nacionalidad'] ?? ''),
            'id_ruta'         => self::entero($datos['id_ruta'] ?? 0),
            'correo'          => self::email($datos['correo'] ?? ''),
            'celular'         => self::numero($datos['celular'] ?? ''),
            'empleado_activo' => isset($datos['empleado_activo']) ? 1 : 0,
            'motivo_baja'     => self::texto($datos['motivo_baja'] ?? ''),

            // Perfil laboral
            'id_ocupacion' => self::entero($datos['id_ocupacion'] ?? 0),
            'id_planilla'  => self::entero($datos['id_planilla'] ?? 0),

            // NORMALIZADO PARA FIRMA DIGITAL
            'salario'      => self::decimal($datos['salario'] ?? 0),

            // NORMALIZADO PARA FIRMA DIGITAL
            'fecha_inicio' => self::fecha($datos['fecha_inicio'] ?? ''),
            'fecha_fin'    => self::fecha($datos['fecha_fin'] ?? ''),

            'cargo_activo' => isset($datos['cargo_activo']) ? 1 : 0

        ];
    }
}