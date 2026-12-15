<?php
declare(strict_types=1);
namespace TimoRoute\TV03;
function canSeeOrder(array $order, ?array $user): bool {
    if (!$user || (int)($user['id'] ?? 0) <= 0) return false;
    return match ($user['role'] ?? '') {
        'admin' => true,
        'staff' => (int)($order['staff_id'] ?? 0) === (int)$user['id'],
        'customer' => (int)($order['customer_id'] ?? 0) === (int)$user['id'],
        default => false,
    };
}
// TODO: use this policy for detail/API/photo and list filtering after TV1 reviews integration.

function checkCsrf(string $token): void {
    // TODO: reject absent or mismatched session token using hash_equals; no writes before check.
    throw new \LogicException('TODO: CSRF validation');
}
function canAdminUsers(?array $actor): bool {
    return ($actor['role'] ?? '') === 'admin' && (int)($actor['id'] ?? 0) > 0;
}
// Account locking has no column in current schema: propose migration to TV1 before implementing.
