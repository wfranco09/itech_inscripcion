<?php

class PerfilLaboral
{

    /**
     * Guarda un perfil laboral.
     */
    public static function crear(array $datos): bool
    {

        // Estos son los datos sensibles que pide la rúbrica
    $camposCriticos = [
    $datos['id_colaborador'],
    $datos['id_ocupacion'],
    $datos['id_planilla'],
    number_format((float)$datos['salario'], 2, '.', ''),
    $datos['fecha_inicio']  
    ];

        $hash = IntegrityAudit::generarHash($camposCriticos);
        $firma = IntegrityAudit::firmar($hash);

        $sql = "INSERT INTO perfiles_laborales
        (
            id_colaborador,
            id_ocupacion,
            id_planilla,
            salario,
            fecha_inicio,
            fecha_fin,
            cargo_activo,
            hash_datos,
            firma_digital
        )

        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return Database::ejecutar($sql, [

            $datos['id_colaborador'],
            $datos['id_ocupacion'],
            $datos['id_planilla'],
            $datos['salario'],
            $datos['fecha_inicio'],
            $datos['fecha_fin'],
            $datos['cargo_activo'],
            $hash,
            $firma

        ]);

    }

}