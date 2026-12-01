<?php

namespace App\Support;

/**
 * Builds LIKE patterns that treat user input literally. Use with
 * `whereRaw("column LIKE ? ESCAPE '!'", [...])`; the same escape works on MySQL,
 * MariaDB, SQLite, and PostgreSQL.
 */
final class LikePattern
{
    public const CLAUSE = " LIKE ? ESCAPE '!'";

    public static function escape(string $value): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);
    }

    public static function contains(string $value): string
    {
        return '%'.self::escape($value).'%';
    }

    public static function startsWith(string $value): string
    {
        return self::escape($value).'%';
    }
}
