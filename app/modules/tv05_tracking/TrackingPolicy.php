<?php
declare(strict_types=1);
namespace TimoRoute\TV05;
function allowedNext(array $order, ?array $user): array {
    if (!\visible($order,$user) || !in_array($user['role']??'', ['admin','staff'],true)) return [];
    $trans=['pending'=>['assigned','cancelled'],'assigned'=>['shipping','cancelled'],'shipping'=>['delivered','cancelled'],'delivered'=>[],'cancelled'=>[]];
    return array_values(array_filter($trans[$order['status']]??[],static fn($s)=> !($s==='assigned'&&empty($order['staff_id'])) && !($s==='shipping'&&empty($order['staff_id'])) && !($s==='cancelled'&&$user['role']==='staff')));
}
// TODO: update order + event atomically and set delivered_at only on delivered transition.
// TODO: validate CSRF and visibility before writing; API/photo routes stay private/no-store.

function findVisibleOrder(\Store $store, string $code, array $actor): ?array {
    // TODO: normalize code, exact match, enforce visible(); do not leak existence of private orders.
    throw new \LogicException('TODO: track by code');
}
function timeline(\Store $store, int $orderId, array $actor): array {
    // TODO: authorize order first; read only matching events ordered by timestamp/id.
    throw new \LogicException('TODO: timeline');
}
function transition(\Store $store, int $orderId, array $actor, string $next, string $note): void {
    // TODO: use allowedNext(); validate against current state in transaction.
    // Update orders and insert events atomically; set delivered_at on delivered only.
    throw new \LogicException('TODO: transition');
}
function trackingPayload(\Store $store, int $orderId, array $actor): array {
    // TODO: return authorized status + timeline only; router sets no-store and JSON headers.
    throw new \LogicException('TODO: tracking API');
}
