<?php
declare(strict_types=1);
namespace TimoRoute\TV01;
final class ModuleRegistry {
    // Contract only: the existing router continues to run until TV1 integrates tested modules.
    public const ACTION_OWNERS = [
        'login'=>'TV03','register'=>'TV03','logout'=>'TV03','save_user'=>'TV03','delete_user'=>'TV03',
        'save_order'=>'TV04','delete_order'=>'TV04',
        'status'=>'TV05','upload'=>'TV05','delete_photo'=>'TV05',
        'save_notice'=>'TV06','delete_notice'=>'TV06',
    ];
    public const PAGE_OWNERS = [
        'home'=>'TV02','login'=>'TV03','register'=>'TV03','users'=>'TV03','user_form'=>'TV03',
        'orders'=>'TV04','order_form'=>'TV04','detail'=>'TV05','map'=>'TV05','api'=>'TV05','photo'=>'TV05',
        'dashboard'=>'TV06','notices'=>'TV06','notice_form'=>'TV06',
    ];
    // TODO: TV1 registers reviewed handlers; authenticate, authorize, validate CSRF before dispatch.
    // Never enable an unfinished handler or fall back to a different database silently.
    public static function dispatchAction(string $action, ?array $actor, array $post, array $files): mixed {
        // TODO: map approved handlers; enforce request method, CSRF and server-side permissions.
        // Keep the old router until each replacement has passed integration tests.
        throw new \LogicException('TODO: dispatch approved action');
    }
    public static function renderPage(string $page, ?array $actor, array $query): string {
        // TODO: resolve only allowed routes; compose shared layout and authorized view data.
        throw new \LogicException('TODO: render reviewed module');
    }
}
