<?php

class Validator
{

    public static function noVacio($valor): bool
    {
        return isset($valor) && trim((string)$valor) !== '';
    }

    public static function soloTexto(string $valor): bool
    {
        return (bool) preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+$/u', $valor);
    }

    public static function documentoValido(string $valor): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9\-]{5,20}$/', $valor);
    }

    public static function edadValida($valor): bool
    {
        return is_numeric($valor)
            && $valor >= 18
            && $valor <= 120;
    }

    public static function emailValido(string $valor): bool
    {
        return filter_var($valor, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function telefonoValido(string $valor): bool
    {
        return (bool) preg_match('/^[0-9+\-\s]{7,15}$/', $valor);
    }

    public static function enteroValido($valor): bool
    {
        return filter_var($valor, FILTER_VALIDATE_INT) !== false
            && (int)$valor > 0;
    }

    public static function decimalValido($valor): bool
    {
        return is_numeric($valor) && $valor > 0;
    }

    public static function sexoValido(string $valor): bool
    {
        return in_array($valor, ['M', 'F', 'Otro']);
    }

    public static function sangreValida(string $valor): bool
    {
        return in_array($valor, [
            'O+',
            'O-',
            'A+',
            'A-',
            'B+',
            'B-',
            'AB+',
            'AB-'
        ]);
    }

    /**
     * Valida todo el formulario.
     */
    public static function validarColaborador(array $datos): array
    {

        $errores = [];

        // Datos personales

        if (!self::documentoValido($datos['num_identidad'])) {
            $errores['num_identidad'] = "Documento inválido.";
        }

        if (!self::soloTexto($datos['nombre'])) {
            $errores['nombre'] = "Nombre inválido.";
        }

        if (!self::soloTexto($datos['apellido'])) {
            $errores['apellido'] = "Apellido inválido.";
        }

        if (!self::edadValida($datos['edad'])) {
            $errores['edad'] = "Edad inválida.";
        }

        if (!self::sangreValida($datos['tipo_sangre'])) {
            $errores['tipo_sangre'] = "Seleccione un tipo de sangre.";
        }

        if (!self::sexoValido($datos['sexo'])) {
            $errores['sexo'] = "Seleccione un sexo.";
        }

        if (!self::soloTexto($datos['nacionalidad'])) {
            $errores['nacionalidad'] = "Nacionalidad inválida.";
        }

        if (!self::enteroValido($datos['id_ruta'])) {
            $errores['id_ruta'] = "Seleccione una ruta.";
        }

        if (!self::emailValido($datos['correo'])) {
            $errores['correo'] = "Correo inválido.";
        }

        if (!self::telefonoValido($datos['celular'])) {
            $errores['celular'] = "Celular inválido.";
        }

        // Perfil laboral

        if (!self::enteroValido($datos['id_ocupacion'])) {
            $errores['id_ocupacion'] = "Seleccione una ocupación.";
        }

        if (!self::enteroValido($datos['id_planilla'])) {
            $errores['id_planilla'] = "Seleccione un tipo de planilla.";
        }

        if (!self::decimalValido($datos['salario'])) {
            $errores['salario'] = "Salario inválido.";
        }

        if (!self::noVacio($datos['fecha_inicio'])) {
            $errores['fecha_inicio'] = "Seleccione una fecha de inicio.";
        }

        return $errores;
    }

}