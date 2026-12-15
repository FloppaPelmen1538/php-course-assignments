<?php
declare(strict_types=1);

final class Cleaner
{
    public static function str(mixed $value): string
    {
        return is_string($value) ? trim(strip_tags($value)) : '';
    }

    public static function validText(string $value, int $maxLength): bool
    {
        return preg_match('/\A[^\x00]{1,' . $maxLength . '}\z/u', $value) === 1;
    }

    public static function uint(mixed $value, int $max = 4294967295): ?int
    {
        if (!is_string($value) && !is_int($value)) {
            return null;
        }
        $number = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $max]]);
        return $number === false ? null : $number;
    }
}
