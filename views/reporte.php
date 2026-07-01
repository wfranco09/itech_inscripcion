<?php

/** @var array<int, array<string, mixed>> $registros */
/** @var bool $mensajeRegistrado */

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Colaboradores</title>
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>
    <div class="contenedor contenedor-ancho">
        <header class="cabecera">
        <img src="views/img/d02.jpg" alt="Logo"
style="width:810px;height:190px;object-fit:contain;margin-bottom:0.2rem;">

<h1 style="margin-top:0;">Bienvenido al Sistema</h1>
<p style="margin-top:0;">Reporte de colaboradores</p>
        </header>

        <?php if ($mensajeRegistrado): ?>
            <div class="caja-exito">Colaborador registrado exitosamente.</div>
        <?php endif; ?>

        <div class="acciones-reporte">
            <a href="index.php" class="boton-secundario">Nuevo Colaborador</a>
            <a href="index.php?accion=exportar" class="boton-enviar">Exportar a Excel</a>
        </div>

        <div class="tabla-scroll">
        <table class="tabla-reporte">
            <thead>

            <tr>

            <th>Código</th>

            <th>Identidad</th>

            <th>Nombre</th>

            <th>Apellido</th>

            <th>Edad</th>

            <th>Sangre</th>

            <th>Sexo</th>

            <th>Nacionalidad</th>

            <th>Ruta</th>

            <th>Correo</th>

            <th>Celular</th>

            <th>Ocupación</th>

            <th>Planilla</th>

            <th>Salario</th>

            <th>Inicio</th>

            <th>Fin</th>

            <th>Cargo</th>

            <th>Empleado</th>

            <th>Integridad</th>

            </tr>

            </thead>
                        <tbody>

            <?php foreach($registros as $r): ?>

            <tr>

            <td><?= $r['id_colaborador'] ?></td>

            <td><?= htmlspecialchars($r['num_identidad']) ?></td>

            <td><?= htmlspecialchars($r['nombre']) ?></td>

            <td><?= htmlspecialchars($r['apellido']) ?></td>

            <td><?= $r['edad'] ?></td>

            <td><?= $r['tipo_sangre'] ?></td>

            <td><?= $r['sexo'] ?></td>

            <td><?= htmlspecialchars($r['nacionalidad']) ?></td>

            <td><?= htmlspecialchars($r['nombre_ruta']) ?></td>

            <td><?= htmlspecialchars($r['correo']) ?></td>

            <td><?= htmlspecialchars($r['celular']) ?></td>

            <td><?= htmlspecialchars($r['nombre_ocupacion']) ?></td>

            <td><?= htmlspecialchars($r['nombre_planilla']) ?></td>

            <td>$<?= number_format($r['salario'],2) ?></td>

            <td><?= $r['fecha_inicio'] ?></td>

            <td><?= $r['fecha_fin'] ?: '-' ?></td>

            <td>

            <?= $r['cargo_activo'] ? 'Activo' : 'Histórico' ?>

            </td>

            <td>

            <?= $r['empleado_activo'] ? 'Activo' : 'Baja' ?>

            </td>

            <td>

            <?php if($r['integridad_valida']): ?>

            <span class="distintivo distintivo-verde">

            Válido

            </span>

            <?php else: ?>

            <span class="distintivo distintivo-rojo">

            Corrompido

            </span>

            <?php endif; ?>

            </td>

            </tr>

            <?php endforeach; ?>

            <?php if(empty($registros)): ?>

            <tr>

            <td colspan="19">

            No existen colaboradores registrados.

            </td>

            </tr>

            <?php endif; ?>

            </tbody>
        </table>
        </div>
    </div>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
