<?php
declare(strict_types=1);
namespace TimoRoute\TV05;
function validatedUploads(array $files): array {
    $names=$files['name']??null;
    if (!is_array($names)||count($names)<1||count($names)>5) throw new \RuntimeException('Chọn từ 1 đến 5 ảnh.');
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp']; $valid=[];
    foreach ($names as $i=>$name) {
        $tmp=$files['tmp_name'][$i]??'';
        if (($files['error'][$i]??null)!==UPLOAD_ERR_OK || ($files['size'][$i]??0)>3*1024*1024 || !is_uploaded_file($tmp)) throw new \RuntimeException('Ảnh không hợp lệ.');
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset($allowed[$mime])) throw new \RuntimeException('Chỉ nhận JPG, PNG, WEBP.');
        $valid[]=['tmp'=>$tmp,'filename'=>bin2hex(random_bytes(16)).'.'.$allowed[$mime]];
    }
    return $valid;
}
// TODO: authorized move_uploaded_file into storage; save photos rows; clean up files on failure.
// Do not store client-provided filenames or expose storage as a public directory.

function savePhotos(\Store $store, int $orderId, array $actor, array $files, string $storage): array {
    // TODO: authorize order, call validatedUploads, move into private storage and save photos rows.
    // Clean up partial writes if any save fails; do not accept client-provided paths.
    throw new \LogicException('TODO: save photos');
}
function photoForView(\Store $store, int $photoId, array $actor, string $storage): array {
    // TODO: check order ownership, resolve safe file path and MIME; TV1 streams authorized response.
    throw new \LogicException('TODO: authorized photo');
}
function deletePhoto(\Store $store, int $photoId, int $orderId, array $actor, string $storage): void {
    // TODO: admin only per current action; match photo.order_id, remove metadata/file safely.
    throw new \LogicException('TODO: delete photo');
}
