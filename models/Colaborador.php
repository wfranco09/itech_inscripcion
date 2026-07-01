<?php
/**
 * Modelo Colaborador
 * Encapsula el acceso a datos del colaborador y sus catálogos.
 */

class Colaborador
{

    /**
     * Guarda un colaborador y devuelve su ID.
     */
    public static function crear(array $datos): int
    {
        $sql = "INSERT INTO colaboradores
        (
            num_identidad,
            nombre,
            apellido,
            edad,
            tipo_sangre,
            sexo,
            nacionalidad,
            id_ruta,
            correo,
            celular,
            empleado_activo,
            motivo_baja
        )
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return Database::insertarYObtenerId($sql, [

            $datos['num_identidad'],
            $datos['nombre'],
            $datos['apellido'],
            $datos['edad'],
            $datos['tipo_sangre'],
            $datos['sexo'],
            $datos['nacionalidad'],
            $datos['id_ruta'],
            $datos['correo'],
            $datos['celular'],
            $datos['empleado_activo'],
            $datos['motivo_baja']

        ]);
    }

    /**
     * Lista las rutas.
     */
    public static function listarRutas(): array
    {
        return Database::consultar("
            SELECT id_ruta, nombre_ruta
            FROM cat_rutas
            ORDER BY nombre_ruta
        ");
    }

    /**
     * Lista las ocupaciones.
     */
    public static function listarOcupaciones(): array
    {
        return Database::consultar("
            SELECT id_ocupacion, nombre_ocupacion
            FROM cat_ocupaciones
            ORDER BY nombre_ocupacion
        ");
    }

    /**
     * Lista los tipos de planilla.
     */
    public static function listarPlanillas(): array
    {
        return Database::consultar("
            SELECT id_planilla, nombre_planilla
            FROM cat_tipos_planilla
            ORDER BY id_planilla
        ");
    }

    /**
     * Verifica si el correo ya existe.
     */
    public static function correoExiste(string $correo): bool
    {
        $resultado = Database::consultar(
            "SELECT id_colaborador
             FROM colaboradores
             WHERE correo = ?",
            [$correo]
        );

        return count($resultado) > 0;
    }

    /**
     * Verifica si la identidad ya existe.
     */
    public static function documentoExiste(string $documento): bool
    {
        $resultado = Database::consultar(
            "SELECT id_colaborador
             FROM colaboradores
             WHERE num_identidad = ?",
            [$documento]
        );

        return count($resultado) > 0;
    }

}