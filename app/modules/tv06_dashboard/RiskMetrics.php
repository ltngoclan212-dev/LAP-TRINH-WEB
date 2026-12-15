<?php
declare(strict_types=1);
namespace TimoRoute\TV06;
function riskState(array $order, \DateTimeImmutable $now): string {
    if (($order['status']??'')==='cancelled') return 'cancelled';
    $tz=new \DateTimeZone('Asia/Ho_Chi_Minh');
    $parse=static function($v) use($tz): ?\DateTimeImmutable {
        if (!is_string($v)||$v==='') return null;
        $d=\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$v,$tz);
        return $d && $d->format('Y-m-d H:i:s')===$v ? $d : null;
    };
    $deadline=$parse($order['deadline']??null);
    if (!$deadline) return 'unknown';
    if (($order['status']??'')==='delivered') {
        $actual=$parse($order['delivered_at']??null);
        return !$actual?'unknown':($actual>$deadline?'late':'on_time');
    }
    if (!in_array($order['status']??'', ['pending','assigned','shipping'],true)) return 'unknown';
    $seconds=$deadline->getTimestamp()-$now->getTimestamp();
    return $seconds<0?'overdue':($seconds<=86400?'due_soon':'in_time');
}
function summarize(array $orders, \DateTimeImmutable $now): array {
    $counts=array_fill_keys(['cancelled','unknown','late','on_time','overdue','due_soon','in_time'],0);
    foreach ($orders as $order) ++$counts[riskState($order,$now)];
    $denominator=$counts['on_time']+$counts['late'];
    return ['total'=>count($orders),'counts'=>$counts,'on_time_rate'=>$denominator?100*$counts['on_time']/$denominator:null];
}
// TODO: dashboard role/scope, filter date range, SQL aggregation, chart and empty state.

function dashboardData(\Store $store, array $actor, string $from, string $to, \DateTimeImmutable $now): array {
    // TODO: require admin; validate range/timezone, filter orders by created_at; define KPI denominators.
    // Reuse summarize(); return status counts and chart data, no customer PII.
    throw new \LogicException('TODO: dashboard data');
}
function warningList(array $orders, \DateTimeImmutable $now): array {
    // TODO: only pending/assigned/shipping; keep due_soon/overdue; sort overdue first.
    throw new \LogicException('TODO: warning list');
}
