<?php
declare(strict_types=1);
namespace TimoRoute\TV02;
// Pass only orders already authorized by TV3/TV4. Never pass the full users table to a view.
function customerOrders(array $orders): string {
    $html = '<section class="tr-customer" aria-label="Đơn hàng của tôi"><h2>Đơn hàng của tôi</h2>';
    if (!$orders) return $html . '<p>Chưa có đơn hàng.</p></section>';
    foreach ($orders as $order) {
        $html .= '<article><a href="?page=detail&amp;id='.(int)$order['id'].'">'
            .\e($order['code']).'</a> · '.\e($order['item']).'</article>';
    }
    return $html.'</section>';
}
// TODO: extract Home markup from public/index.php; preserve existing brand and form contracts.
// TODO: coordinate customer detail with TV5 and profile/auth with TV3.

function homeView(): string {
    // TODO: extract Home/hero, navigation and calls to action from existing index.php.
    // Reuse existing logo, hero.svg and brand colors; use links to the original routes.
    throw new \LogicException('TODO: Home');
}
function navigationView(?array $actor): string {
    // TODO: render menu by role, mobile menu, login/logout links; backend checks stay in TV3.
    throw new \LogicException('TODO: navigation');
}
function orderRequestForm(array $values = []): string {
    // TODO: POST action=save_order; include csrf(), item, origin, destination, deadline, notes.
    // Customer id must be derived from session on the server, not trusted from this form.
    throw new \LogicException('TODO: customer order form');
}
function trackingSearchView(): string {
    // TODO: build search UI and preserve TV5 authorization contract; do not expose private order data.
    throw new \LogicException('TODO: tracking search');
}
function profileView(array $actor): string {
    // TODO: own-profile form; coordinate action names with TV3/TV1. Never render password hashes.
    throw new \LogicException('TODO: profile view');
}
function authFormView(string $type): string {
    // TODO: login/register views using existing POST action names and csrf(); coordinate with TV3.
    throw new \LogicException('TODO: auth form');
}
