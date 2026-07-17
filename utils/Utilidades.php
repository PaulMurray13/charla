<?php
/**
 * Clase Utilidades
 * Métodos estáticos para validación, sanitización y funciones matemáticas.
 * PSR-1 | DRY | OWASP A03:2021
 */
class Utilidades
{
    // ── Validación ──────────────────────────────────────────────────────────

    public static function validarNumero(mixed $valor): bool
    {
        return filter_var($valor, FILTER_VALIDATE_FLOAT) !== false;
    }

    public static function validarEntero(mixed $valor): bool
    {
        return filter_var($valor, FILTER_VALIDATE_INT) !== false;
    }

    public static function validarFecha(string $fecha): bool
    {
        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha);
    }

    public static function validarRango(mixed $valor, float $min, float $max): bool
    {
        return self::validarNumero($valor) && (float)$valor >= $min && (float)$valor <= $max;
    }

    // ── Sanitización / OWASP XSS ────────────────────────────────────────────

    public static function limpiar(mixed $valor): string
    {
        return htmlspecialchars(trim((string)$valor), ENT_QUOTES, 'UTF-8');
    }

    public static function limpiarFloat(mixed $valor): float
    {
        return (float) filter_var($valor, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    public static function limpiarInt(mixed $valor): int
    {
        return (int) filter_var($valor, FILTER_SANITIZE_NUMBER_INT);
    }

    // ── Matemáticas ─────────────────────────────────────────────────────────

    public static function sqr(float $n): float
    {
        return sqrt($n);
    }

    public static function potencia(float $base, int $exp): float
    {
        return pow($base, $exp);
    }

    public static function media(array $datos): float
    {
        if (count($datos) === 0) return 0;
        return array_sum($datos) / count($datos);
    }

    public static function desviacionEstandar(array $datos): float
    {
        $n = count($datos);
        if ($n < 2) return 0;
        $media = self::media($datos);
        $suma  = 0;
        foreach ($datos as $x) {
            $suma += pow($x - $media, 2);
        }
        return self::sqr($suma / ($n - 1));
    }

    // ── Navegación ──────────────────────────────────────────────────────────

    public static function enlaceMenu(string $url = 'index.php'): string
    {
        return '<a href="' . self::limpiar($url) . '" class="btn-back">&#8592; Volver al Menú</a>';
    }
}
