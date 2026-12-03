<?php

namespace Minds\Helpers;

use PDOException;
use Throwable;

/**
 * Detects a dead MySQL connection ("server has gone away" / "lost connection").
 *
 * PDOException::getCode() returns the SQLSTATE string (e.g. "HY000"), never the
 * driver code, so `getCode() === 2006` never matches. The MySQL driver code is
 * in errorInfo[1]. Long-running consumers must exit on this so the container
 * restarts with a fresh connection, instead of failing every message forever.
 */
class MySQLConnectionLost
{
    /** CR_SERVER_GONE_ERROR, CR_SERVER_LOST */
    private const CODES = [2006, 2013];

    public static function is(?Throwable $e): bool
    {
        for ($depth = 0; $e && $depth < 10; $e = $e->getPrevious(), $depth++) {
            if (!$e instanceof PDOException) {
                continue;
            }
            if (in_array((int) ($e->errorInfo[1] ?? 0), self::CODES, true)) {
                return true;
            }
            if (preg_match('/\b(2006|2013)\b.*(gone away|Lost connection)/i', $e->getMessage())) {
                return true;
            }
        }
        return false;
    }
}
