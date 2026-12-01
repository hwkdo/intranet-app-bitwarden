<?php

declare(strict_types=1);

namespace Hwkdo\IntranetAppBitwarden\Support;

use App\Models\Gvp;

/**
 * Bitwarden/Vaultwarden erlaubt höchstens 100 Zeichen für Gruppen- und Sammlungsnamen.
 * Längere GVP-Bezeichnungen werden an einer Wortgrenze gekürzt, der Zusatz „(Gesamt)“ bleibt erhalten.
 */
final class BitwardenName
{
    public const MAX_LENGTH = 100;

    public const GESAMT_SUFFIX = ' (Gesamt)';

    private const ELLIPSIS = '…';

    public static function forGvp(Gvp $gvp, string $suffix = ''): string
    {
        return self::withSuffix((string) $gvp->bezeichnung, $suffix);
    }

    public static function withSuffix(string $name, string $suffix = '', int $max = self::MAX_LENGTH): string
    {
        $name = trim($name);

        if ($suffix === '') {
            return self::limit($name, $max);
        }

        if (mb_strlen($name.$suffix) <= $max) {
            return $name.$suffix;
        }

        $roomForName = $max - mb_strlen($suffix);

        if ($roomForName < 1) {
            return self::limit($suffix, $max);
        }

        return self::limit($name, $roomForName).$suffix;
    }

    public static function limit(string $name, int $max = self::MAX_LENGTH): string
    {
        $name = trim($name);

        if ($name === '' || $max < 1) {
            return '';
        }

        if (mb_strlen($name) <= $max) {
            return $name;
        }

        $ellipsisLength = mb_strlen(self::ELLIPSIS);

        if ($max <= $ellipsisLength) {
            return mb_substr(self::ELLIPSIS, 0, $max);
        }

        $budget = $max - $ellipsisLength;
        $cut = mb_substr($name, 0, $budget);
        $next = mb_substr($name, $budget, 1);

        if ($next !== '' && $next !== ' ' && $next !== '/') {
            $space = mb_strrpos($cut, ' ');

            if ($space !== false && $space >= (int) floor($budget * 0.5)) {
                $cut = mb_substr($cut, 0, $space);
            }
        }

        $cut = rtrim($cut, " \t/");

        if ($cut === '') {
            $cut = rtrim(mb_substr($name, 0, $budget));
        }

        return $cut.self::ELLIPSIS;
    }
}
