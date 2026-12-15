<?php
declare(strict_types=1);
namespace TimoRoute\TV04;
function validateOrderInput(array $post): array {
    $values=[];
    foreach (['item','origin','destination'] as $key) {
        $value=trim((string)($post[$key]??''));
        if ($value==='') throw new \InvalidArgumentException('Thiếu '.$key);
        $values[$key]=$value; // TODO: validate length against VARCHAR(255) and field types.
    }
    $deadline=(string)($post['deadline']??'');
    $date=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$deadline,new \DateTimeZone('Asia/Ho_Chi_Minh'));
    if (!$date || $date->format('Y-m-d\TH:i')!==$deadline) throw new \InvalidArgumentException('Hạn giao không hợp lệ.');
    return $values+['deadline'=>$date->format('Y-m-d H:i:s'),'notes'=>trim((string)($post['notes']??''))];
}
// TODO: add business rule for deadline relative to created_at; test old order edits.
