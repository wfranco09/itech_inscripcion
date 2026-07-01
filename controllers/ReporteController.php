<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/IntegrityAudit.php';

class ReporteController
{

    public static function mostrar(): void
    {

        $sql = "

        SELECT

        c.*,
        r.nombre_ruta,
        o.nombre_ocupacion,
        p.nombre_planilla,

        pl.id_ocupacion,
        pl.id_planilla,
        pl.salario,
        pl.fecha_inicio,
        pl.fecha_fin,
        pl.cargo_activo,
        pl.hash_datos,
        pl.firma_digital

        FROM colaboradores c

        INNER JOIN perfiles_laborales pl
            ON c.id_colaborador = pl.id_colaborador

        INNER JOIN cat_rutas r
            ON c.id_ruta = r.id_ruta

        INNER JOIN cat_ocupaciones o
            ON pl.id_ocupacion = o.id_ocupacion

        INNER JOIN cat_tipos_planilla p
            ON pl.id_planilla = p.id_planilla

        ORDER BY c.id_colaborador DESC

        ";

        $registros = Database::consultar($sql);

        foreach ($registros as &$r) {

            $campos = [
                $r['id_colaborador'],
                $r['id_ocupacion'],
                $r['id_planilla'],
                $r['salario'],
                $r['fecha_inicio']
            ];

            $r['integridad_valida'] = IntegrityAudit::auditar(
                $campos,
                $r['firma_digital']
            );
        }

        $mensajeRegistrado = isset($_GET['registrado']);

        require __DIR__ . '/../views/reporte.php';
    }


    public static function exportarExcel(): void
    {

        $sql = "

        SELECT

        c.id_colaborador,
        c.num_identidad,
        c.nombre,
        c.apellido,
        c.edad,
        c.tipo_sangre,
        c.sexo,
        c.nacionalidad,
        r.nombre_ruta,
        c.correo,
        c.celular,

        o.nombre_ocupacion,
        p.nombre_planilla,

        pl.salario,
        pl.fecha_inicio,
        pl.fecha_fin,
        pl.cargo_activo,

        c.empleado_activo

        FROM colaboradores c

        INNER JOIN perfiles_laborales pl
            ON c.id_colaborador = pl.id_colaborador

        INNER JOIN cat_rutas r
            ON c.id_ruta = r.id_ruta

        INNER JOIN cat_ocupaciones o
            ON pl.id_ocupacion = o.id_ocupacion

        INNER JOIN cat_tipos_planilla p
            ON pl.id_planilla = p.id_planilla

        ORDER BY c.id_colaborador

        ";

        $datos = Database::consultar($sql);

        header("Content-Type: text/csv; charset=UTF-8");
        header("Content-Disposition: attachment; filename=colaboradores.csv");
        header("Pragma: no-cache");

        $salida = fopen("php://output", "w");

        // BOM para Excel (acentos correctos)
        fprintf($salida, chr(0xEF).chr(0xBB).chr(0xBF));

        // ENCABEZADOS (SEPARADOS POR ;)
        fputcsv($salida, [
            "Código",
            "Identidad",
            "Nombre",
            "Apellido",
            "Edad",
            "Tipo Sangre",
            "Sexo",
            "Nacionalidad",
            "Ruta",
            "Correo",
            "Celular",
            "Ocupación",
            "Planilla",
            "Salario",
            "Fecha Inicio",
            "Fecha Fin",
            "Cargo Activo",
            "Empleado Activo"
        ], ";");

        // DATOS
        foreach ($datos as $fila) {

            fputcsv($salida, [
                $fila['id_colaborador'],
                $fila['num_identidad'],
                $fila['nombre'],
                $fila['apellido'],
                $fila['edad'],
                $fila['tipo_sangre'],
                $fila['sexo'],
                $fila['nacionalidad'],
                $fila['nombre_ruta'],
                $fila['correo'],
                $fila['celular'],
                $fila['nombre_ocupacion'],
                $fila['nombre_planilla'],
                $fila['salario'],
                $fila['fecha_inicio'],
                $fila['fecha_fin'],
                $fila['cargo_activo'] ? "Sí" : "No",
                $fila['empleado_activo'] ? "Sí" : "No"
            ], ";");
        }

        fclose($salida);
        exit;
    }
}