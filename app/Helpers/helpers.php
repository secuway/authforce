<?php

use App\Models\Setting;

if (! function_exists('maxUploadSize')) {

    function maxUploadSize(): string
    {
        $uploadMaxSize = ini_get('upload_max_filesize');
        $postMaxSize = ini_get('post_max_size');

        $uploadMaxSizeBytes = convertToBytes($uploadMaxSize);
        $postMaxSizeBytes = convertToBytes($postMaxSize);

        $minSizeBytes = min($uploadMaxSizeBytes, $postMaxSizeBytes);

        $minSizeMB = $minSizeBytes / (1024 * 1024);

        return $minSizeMB . 'MB';
    }

}

if (! function_exists('convertToBytes')) {

    function convertToBytes($size): float|int
    {
        $unit = strtoupper(substr($size, -1));
        $size = (int) $size;

        return match ($unit) {
            'G' => $size * 1024 * 1024 * 1024,
            'M' => $size * 1024 * 1024,
            'K' => $size * 1024,
            default => $size,
        };
    }

}

if (! function_exists('usageNumberFormat')) {

    function usageNumberFormat($number): string
    {
        if (preg_match('/^\d+\.\d{5}$/', $number)) {

            $last_three_decimals = substr($number, -3);

            if ($last_three_decimals === '000') {
                return number_format($number, 2, ',', '.');
            }
        }

        return number_format($number, 3, ',', '.');
    }

}

if (! function_exists('nonCompleteMonth')) {

    function nonCompleteMonth($days, $month, $year): string
    {

        //Get days in month by month number
        if ($month < 1 || $month > 12 || $year < 1) {
            return "Invalid month or year.";
        }

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        if ($days !== $daysInMonth) {
            return '- ' . $days . ' dagen';
        }

        return '';
    }

}

if (! function_exists ('getSetting')) {

    function getSetting($key): string|null
    {
        return Setting::where('key', $key)->first()->value ?? null;
    }
}

if (! function_exists ('setSetting')) {

    function setSetting($key, $value): void
    {
        Setting::where('key', $key)->update(['value' => $value]);
    }
}

if (! function_exists('array_is_assoc')) {
    function array_is_assoc(array $arr): bool
    {
        if (array() === $arr) return false;
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
}

if (! function_exists('stringify_value')) {
    function stringify_value(mixed $value): string
    {
        return match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            $value === null  => 'null',
            is_scalar($value) => (string) $value,
            default => json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        };
    }
}

if (! function_exists('flatten_to_lines')) {
    function flatten_to_lines(array $data, string $prefix = ''): array
    {
        $lines = [];

        foreach ($data as $key => $value) {
            // Build the next path segment
            $segment = is_int($key)
                ? "[{$key}]"
                : ($prefix === '' ? $key : ".{$key}");

            $path = $prefix . $segment;

            if (is_array($value)) {
                // Recurse into arrays/objects
                $lines = array_merge($lines, flatten_to_lines($value, $path));
            } else {
                $lines[] = $path . ' = ' . stringify_value($value);
            }
        }

        return $lines;
    }
}
