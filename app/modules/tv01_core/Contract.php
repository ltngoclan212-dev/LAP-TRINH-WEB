<?php
declare(strict_types=1);
namespace TimoRoute\TV01;
final class Contract {
    public const ROLES = ['admin','staff','customer'];
    public const STATES = ['pending','assigned','shipping','delivered','cancelled'];
    public const TABLES = ['users','orders','events','photos','notices'];
    public const TIMEZONE = 'Asia/Ho_Chi_Minh';
    // TODO: Agree schema and transition rules; update docs and SQL together.
    public static function validRole(string $role): bool { return in_array($role, self::ROLES, true); }
    public static function validState(string $state): bool { return in_array($state, self::STATES, true); }
}

function bootDatabase(array $config): \Store {
    // TODO 1: validate driver and required environment variables; do not switch to demo on error.
    // TODO 2: load Store.php at bootstrap; initialize PDO with the agreed timezone.
    throw new \LogicException('TODO: bootstrap database');
}
function verifySchema(\Store $store): array {
    // TODO: check the five tables, keys and column definitions against database/timoroute.sql.
    // Report errors; do not modify production schema here.
    throw new \LogicException('TODO: verify schema');
}
function runAtomic(\Store $store, callable $operation): mixed {
    // TODO: add a transaction API to Store using its private PDO; rollback on failure.
    // Keep demo behavior explicit; no fake transactions. Use this contract for orders/events.
    throw new \LogicException('TODO: transaction adapter');
}
