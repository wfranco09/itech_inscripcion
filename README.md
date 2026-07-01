# iTECH - Formulario de Inscripción (Laboratorio PHP)

Proyecto en PHP + MySQL con arquitectura MVC, validación y sanitización
orientada a objetos, firma/auditoría de integridad con OpenSSL, y
exportación a Excel.

## 1. Requisitos
- XAMPP/WAMP con PHP 8+ y la extensión **OpenSSL** habilitada (viene activa por defecto).
- MySQL / MariaDB (incluido en XAMPP).

## 2. Instalación
1. Copia la carpeta `itech_inscripcion` dentro de `C:\xampp\htdocs\` (o `htdocs` de tu WAMP).
2. Abre `http://127.0.0.1/phpmyadmin/`, crea la base importando el archivo `sql/database.sql`
   (botón "Importar" > seleccionar archivo > Ejecutar). Esto crea la BD `itech_inscripciones`
   con sus tablas, llaves foráneas y datos semilla (países y áreas de interés).
3. Ejecuta **una sola vez** el script de llaves para OpenSSL, abriendo en el navegador:
   `http://127.0.0.1/itech_inscripcion/generar_llaves.php`
   Esto crea `config/keys/private.pem` y `config/keys/public.pem`, usadas para firmar
   y luego auditar la integridad de cada registro.
4. Verifica en `config/Database.php` que el usuario/clave de MySQL coincidan con tu XAMPP
   (por defecto usuario `root` sin clave, que es lo típico en XAMPP).
5. Abre `http://127.0.0.1/itech_inscripcion/index.php` para ver el formulario.

## 3. Estructura (MVC)
```
itech_inscripcion/
├── config/
│   ├── Database.php        Conexión PDO (Singleton)
│   └── keys/                Llaves RSA (se generan con generar_llaves.php)
├── models/
│   ├── Validator.php        Validación de datos (métodos estáticos)
│   ├── Sanitizer.php        Sanitización / limpieza de datos (métodos estáticos)
│   ├── IntegrityAudit.php   Firma y verificación OpenSSL
│   └── Inscrito.php         Acceso a datos del inscrito
├── controllers/
│   ├── InscripcionController.php
│   └── ReporteController.php
├── views/
│   ├── formulario.php
│   ├── reporte.php
│   ├── css/style.css
│   └── partials/footer.php
├── sql/database.sql
├── generar_llaves.php
└── index.php                Front Controller
```

## 4. Cómo funciona la auditoría de integridad (parte 20 de la rúbrica)
- Al guardar un inscrito, se genera un **hash SHA-256** de sus campos críticos
  (Identidad, Nombre, Apellido, Correo, Celular, Sexo) y se **firma** con la
  llave privada RSA (OpenSSL). El hash y la firma se guardan en la BD.
- En el **Reporte**, por cada registro se recalcula el hash con los datos
  **actuales** de la BD y se **verifica** contra la firma guardada usando la
  llave pública.
  - Si coincide → distintivo **verde** ("Válido"): los datos no han sido alterados.
  - Si no coincide (por ejemplo, si alguien edita el registro directo en phpMyAdmin)
    → distintivo **rojo** ("Corrompido").

## 5. Notas
- La exportación a Excel (`index.php?accion=exportar`) genera un archivo `.xls`
  compatible con Excel, sin depender de librerías externas.
- Los nombres y apellidos se guardan en formato "Tipo Título" automáticamente
  (Data Cleaning), gracias a `Sanitizer::tituloCapitalizado()`.
- El pie de página muestra el año actual dinámicamente con `date('Y')`.
