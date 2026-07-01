<?php
/**
 * Clase Database
 * Maneja la conexión a MySQL mediante PDO (patrón Singleton)
 * y expone métodos de conveniencia para consultas/ejecuciones.
 */
class Database
{
    private static ?PDO $conexion = null;

    private const HOST = '127.0.0.1';
    private const PORT = '3307'; // Ajusta a 3306 si tu XAMPP usa el puerto default
    private const DB_NAME = 'itech_colaboradores';
    private const USER = 'root';
    private const PASS = '';
    private const CHARSET = 'utf8mb4';

    public static function conectar(): PDO
    {
        if (self::$conexion === null) {
            try {
                $dsn = "mysql:host=" . self::HOST . ";port=" . self::PORT . ";dbname=" . self::DB_NAME . ";charset=" . self::CHARSET;
                self::$conexion = new PDO($dsn, self::USER, self::PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }
        return self::$conexion;
    }

    public static function consultar(string $sql, array $params = []): array
    {
        $stmt = self::conectar()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function consultarUna(string $sql, array $params = []): ?array
    {
        $stmt = self::conectar()->prepare($sql);
        $stmt->execute($params);
        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    public static function ejecutar(string $sql, array $params = []): bool
    {
        $stmt = self::conectar()->prepare($sql);
        return $stmt->execute($params);
    }

    public static function insertarYObtenerId(string $sql, array $params = []): int
    {
        self::ejecutar($sql, $params);
        return (int) self::conectar()->lastInsertId();
    }
}