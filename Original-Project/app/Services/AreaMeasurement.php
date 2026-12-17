<?php

namespace App\Services;

final class AreaMeasurement
{
    /** @var array<string, array{label: string, square_meters: int|float}> */
    private const UNITS = [
        'sqm' => ['label' => 'متر مربع', 'square_meters' => 1],
        'sqft' => ['label' => 'فوت مربع', 'square_meters' => 0.09290304],
        'jerib' => ['label' => 'جریب', 'square_meters' => 2000],
        'acre' => ['label' => 'ایکر', 'square_meters' => 4046.8564224],
        'hectare' => ['label' => 'هکتار', 'square_meters' => 10000],
        'biswa' => ['label' => 'بسوه', 'square_meters' => 100],
        'kanal' => ['label' => 'کنال', 'square_meters' => 505.857],
        'marla' => ['label' => 'مرل', 'square_meters' => 25.2929],
    ];

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_map(static fn (array $unit): string => $unit['label'], self::UNITS);
    }

    public static function label(string $unit): string
    {
        return self::UNITS[$unit]['label'] ?? self::UNITS['sqm']['label'];
    }

    public static function toSquareMeters(float $value, string $unit): float
    {
        return $value * (self::UNITS[$unit]['square_meters'] ?? self::UNITS['sqm']['square_meters']);
    }

    public static function isValid(string $unit): bool
    {
        return isset(self::UNITS[$unit]);
    }
}
