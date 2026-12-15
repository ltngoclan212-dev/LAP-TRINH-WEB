<?php
declare(strict_types=1);
namespace TimoRoute\TV04;
function orderListView(array $result, array $filters): string {
    // TODO: table, empty state, search/status filter, pagination links preserving filters.
    // Escape all user-controlled text with e(); show only authorized result rows.
    throw new \LogicException('TODO: list and pagination UI');
}
function orderFormView(array $order, array $customers, array $staff): string {
    // TODO: form action=save_order, csrf(), id, item/origin/destination/deadline/notes.
    // Admin customer/staff select; coordinate shared layout with TV2.
    throw new \LogicException('TODO: order form');
}
