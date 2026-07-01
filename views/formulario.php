<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Colaboradores</title>

    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>

<div class="contenedor">

<header class="cabecera">

    <div class="logo-container">
        <img src="views/img/Titulo7.jpg" alt="Logo" class="logo-img">
    </div>

    <h1>Bienvenido al Sistema</h1>
    <p>Registro de Colaboradores</p>

</header>

<form class="formulario" action="index.php?accion=guardar" method="POST">

<?php if(!empty($errores)): ?>

<div class="caja-errores">

<strong>Corrija los siguientes errores:</strong>

<ul>

<?php foreach($errores as $error): ?>

<li><?= htmlspecialchars($error) ?></li>

<?php endforeach; ?>

</ul>

</div>

<?php endif; ?>


<h2>Datos del Colaborador</h2>

<div class="grid-formulario">

<div class="campo">
<label>Documento de Identidad</label>
<input
type="text"
name="num_identidad"
value="<?= htmlspecialchars($valoresPrevios['num_identidad'] ?? '') ?>"
required>
</div>


<div class="campo">
<label>Nombre</label>
<input
type="text"
name="nombre"
value="<?= htmlspecialchars($valoresPrevios['nombre'] ?? '') ?>"
required>
</div>


<div class="campo">
<label>Apellido</label>
<input
type="text"
name="apellido"
value="<?= htmlspecialchars($valoresPrevios['apellido'] ?? '') ?>"
required>
</div>


<div class="campo">
<label>Edad</label>
<input
type="number"
name="edad"
min="18"
max="120"
value="<?= htmlspecialchars($valoresPrevios['edad'] ?? '') ?>"
required>
</div>


<div class="campo">

<label>Tipo de Sangre</label>

<select name="tipo_sangre" required>

<option value="">Seleccione...</option>

<option>O+</option>
<option>O-</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>AB+</option>
<option>AB-</option>

</select>

</div>


<div class="campo">

<label>Sexo</label>

<select name="sexo" required>

<option value="">Seleccione...</option>

<option value="M">Masculino</option>

<option value="F">Femenino</option>

<option value="Otro">Otro</option>

</select>

</div>


<div class="campo">

<label>Nacionalidad</label>

<input
type="text"
name="nacionalidad"
value="<?= htmlspecialchars($valoresPrevios['nacionalidad'] ?? '') ?>"
required>

</div>


<div class="campo">

<label>Ruta</label>

<select name="id_ruta" required>

<option value="">Seleccione...</option>

<?php foreach($rutas as $ruta): ?>

<option value="<?= $ruta['id_ruta'] ?>">

<?= htmlspecialchars($ruta['nombre_ruta']) ?>

</option>

<?php endforeach; ?>

</select>

</div>


<div class="campo">

<label>Correo</label>

<input
type="email"
name="correo"
value="<?= htmlspecialchars($valoresPrevios['correo'] ?? '') ?>"
required>

</div>


<div class="campo">

<label>Celular</label>

<input
type="text"
name="celular"
value="<?= htmlspecialchars($valoresPrevios['celular'] ?? '') ?>"
required>

</div>

</div>


<hr>

<h2>Perfil Laboral</h2>

<div class="grid-formulario">


<div class="campo">

<label>Ocupación</label>

<select name="id_ocupacion" required>

<option value="">Seleccione...</option>

<?php foreach($ocupaciones as $ocupacion): ?>

<option value="<?= $ocupacion['id_ocupacion'] ?>">

<?= htmlspecialchars($ocupacion['nombre_ocupacion']) ?>

</option>

<?php endforeach; ?>

</select>

</div>


<div class="campo">

<label>Planilla</label>

<select name="id_planilla" required>

<option value="">Seleccione...</option>

<?php foreach($planillas as $planilla): ?>

<option value="<?= $planilla['id_planilla'] ?>">

<?= htmlspecialchars($planilla['nombre_planilla']) ?>

</option>

<?php endforeach; ?>

</select>

</div>


<div class="campo">

<label>Salario</label>

<input
type="number"
step="0.01"
name="salario"
required>

</div>


<div class="campo">

<label>Fecha Inicio</label>

<input
type="date"
name="fecha_inicio"
required>

</div>


<div class="campo">

<label>Fecha Fin</label>

<input
type="date"
name="fecha_fin">

</div>


<div class="campo">

<label>

<input
type="checkbox"
name="cargo_activo"
checked>

Cargo Activo

</label>

</div>


<div class="campo">

<label>

<input
type="checkbox"
name="empleado_activo"
checked>

Empleado Activo

</label>

</div>


<div class="campo campo-completo">

<label>Motivo de Baja</label>

<textarea
name="motivo_baja"
rows="3"></textarea>

</div>

</div>

<p class="fecha-formulario">

Fecha del formulario:
<?= date('d/m/Y') ?>

</p>

<button class="boton-enviar">

Guardar Colaborador

</button>

</form>

</div>

<?php require __DIR__.'/partials/footer.php'; ?>

</body>
</html>