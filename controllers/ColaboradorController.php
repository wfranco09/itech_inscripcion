<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Validator.php';
require_once __DIR__ . '/../models/Sanitizer.php';
require_once __DIR__ . '/../models/IntegrityAudit.php';
require_once __DIR__ . '/../models/Colaborador.php';
require_once __DIR__ . '/../models/PerfilLaboral.php';

class ColaboradorController
{

    public static function mostrarFormulario(array $errores = [], array $valoresPrevios = []): void
    {
        $rutas = Colaborador::listarRutas();
        $ocupaciones = Colaborador::listarOcupaciones();
        $planillas = Colaborador::listarPlanillas();

        require __DIR__ . '/../views/formulario.php';
    }

    public static function procesarFormulario(): void
    {

        $datosSucios = $_POST;

        // Sanitización
        $datos = Sanitizer::sanitizarColaborador($datosSucios);

        // Validación
        $errores = Validator::validarColaborador($datos);

        // Validar identidad repetida
        if (empty($errores) && Colaborador::documentoExiste($datos['num_identidad'])) {
            $errores['num_identidad'] = 'Ya existe un colaborador con esa identidad.';
        }

        // Validar correo repetido
        if (empty($errores) && Colaborador::correoExiste($datos['correo'])) {
            $errores['correo'] = 'Ya existe un colaborador con ese correo.';
        }

        if (!empty($errores)) {

            self::mostrarFormulario($errores, $datosSucios);
            return;

        }

        /*
         * Guardar colaborador
         */

        $idColaborador = Colaborador::crear([

            'num_identidad' => $datos['num_identidad'],
            'nombre' => $datos['nombre'],
            'apellido' => $datos['apellido'],
            'edad' => $datos['edad'],
            'tipo_sangre' => $datos['tipo_sangre'],
            'sexo' => $datos['sexo'],
            'nacionalidad' => $datos['nacionalidad'],
            'id_ruta' => $datos['id_ruta'],
            'correo' => $datos['correo'],
            'celular' => $datos['celular'],
            'empleado_activo' => $datos['empleado_activo'],
            'motivo_baja' => $datos['motivo_baja']

        ]);

        /*
         * Guardar perfil laboral
         */

        PerfilLaboral::crear([

            'id_colaborador' => $idColaborador,
            'id_ocupacion' => $datos['id_ocupacion'],
            'id_planilla' => $datos['id_planilla'],
            'salario' => $datos['salario'],
            'fecha_inicio' => $datos['fecha_inicio'],
            'fecha_fin' => $datos['fecha_fin'],
            'cargo_activo' => $datos['cargo_activo']

        ]);

        header("Location: index.php?accion=reporte&registrado=1");
        exit;
    }

}