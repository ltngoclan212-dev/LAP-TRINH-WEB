<?php
declare(strict_types=1);
namespace TimoRoute\TV06;
function validateNotice(array $post): array {
    $title=trim((string)($post['title']??''));
    $body=\safeBody((string)($post['body']??'')); // Existing helper; test allowed HTML and XSS cases.
    if ($title==='' || trim(strip_tags($body))==='') throw new \InvalidArgumentException('Thiếu tiêu đề hoặc nội dung.');
    return ['title'=>$title,'body'=>$body];
}
// TODO: length limits, admin-only CRUD, CSRF, editor and pagination; never render unsanitized HTML.

function listNotices(\Store $store, array $actor, int $page, int $size=6): array {
    // TODO: admin management list, pagination, return safe content only.
    throw new \LogicException('TODO: notice list');
}
function saveNotice(\Store $store, array $actor, array $post, int $id=0): int {
    // TODO: admin-only, validateNotice, check title length, CSRF at router, preserve created_at on edit.
    throw new \LogicException('TODO: save notice');
}
function deleteNotice(\Store $store, array $actor, int $id): void {
    // TODO: admin-only, confirm exists, delete; reject direct unauthorized requests.
    throw new \LogicException('TODO: delete notice');
}
