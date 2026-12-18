<?php

declare(strict_types=1);

namespace Bite\Nibble;

use RuntimeException;

class Helper
{
    public static function isLocalServer(): bool
    {
        return getenv('SERVER_LOCATION') === 'MILOS_DEV_LOCAL';
    }

    public static function httpProtocol(): string
    {
        return self::isLocalServer() ? 'http://' : 'https://';
    }

    public static function ipInRange(string $ip, string $range): bool
    {
        [$subnet, $bits] = str_contains($range, '/') ? explode('/', $range, 2) : [$range, null];

        if(!filter_var($ip, FILTER_VALIDATE_IP) || !filter_var($subnet, FILTER_VALIDATE_IP)){
            return false;
        }

        $ipBin = inet_pton($ip);
        $subBin = inet_pton($subnet);

        if($ipBin === false || $subBin === false || strlen($ipBin) !== strlen($subBin)){		// IPv4 vs IPv6
            return false;
        }

        $maxBits = strlen($ipBin) * 8;

        if ($bits === null) {
            $bits = $maxBits;

        } elseif(!ctype_digit($bits) || (int)$bits > $maxBits){		// "", "abc", "-1", "200" → neplatné, ne "vše"

            return false;

        } else {
            $bits = (int)$bits;
        }

        $bytes = intdiv($bits, 8);
        $rest = $bits % 8;

        if(substr($ipBin, 0, $bytes) !== substr($subBin, 0, $bytes)){
            return false;
        }

        if($rest === 0){
            return true;
        }

        $mask = chr((0xFF << (8 - $rest)) & 0xFF);

        return ($ipBin[$bytes] & $mask) === ($subBin[$bytes] & $mask);
    }

    /**
     * @param list<string> $ranges
     */
    public static function ipInAnyRange(string $ip, array $ranges): bool
    {
        return array_any($ranges, fn($range) => self::ipInRange($ip, $range));
    }

    public static function escape(string|int|float|null $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    public static function assertFileExists(string $filepath): void
    {
        if (!is_file($filepath)) {
            throw new RuntimeException("Included file '$filepath' not found.");
        }
    }

    public static function requireFile(View $view, string $file): string
    {
        $filepath = $view->rootDir . '/' . $file;

        self::assertFileExists($filepath);

        return file_get_contents($filepath);
    }
}