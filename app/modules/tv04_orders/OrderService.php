<?php
declare(strict_types=1);
namespace TimoRoute\TV04;
final class OrderService {
    public function __construct(private \Store $store) {}
    public function listVisible(?array $user, string $query='', string $status='', int $page=1, int $size=6): array {
        // Existing helper visible() must be loaded by bootstrap; no unrestricted listing.
        $query = trim($query); $size = max(1, min(100, $size));
        $rows = array_values(array_filter($this->store->all('orders'), static function(array $o) use($user,$query,$status): bool {
            if (!\visible($o,$user) || ($status !== '' && $o['status'] !== $status)) return false;
            $haystack = implode(' ', [$o['code'],$o['item'],$o['origin'],$o['destination']]);
            return $query === '' || (function_exists('mb_stripos') ? mb_stripos($haystack,$query,0,'UTF-8') !== false : stripos($haystack,$query) !== false);
        }));
        $total=count($rows); $pages=max(1,(int)ceil($total/$size)); $page=max(1,min($pages,$page));
        return ['rows'=>array_slice($rows,($page-1)*$size,$size),'total'=>$total,'page'=>$page,'pages'=>$pages];
    }
    // TODO: create/update/cancel/delete and assign staff; validate actor and all foreign keys.
    // Keep code unique; terminal orders cannot be edited casually. Preserve history.
    // Coordinate atomic order + event write with TV1 and TV5; do not implement two competing status handlers.
    public function detail(int $id, array $actor): array {
        // TODO: fetch order by id; reject missing order or !visible(order, actor).
        throw new \LogicException('TODO: order detail');
    }
    public function create(array $actor, array $post): int {
        // TODO: admin/customer only, validate input, customer_id and staff_id by role.
        // Generate unique code, set created_at/deadline, pending or assigned, delivered_at=null.
        // Save order and initial event via TV1 atomic adapter; return new order id.
        throw new \LogicException('TODO: create order');
    }
    public function update(int $id, array $actor, array $post): void {
        // TODO: admin only, fetch existing order; validate edits and preserve immutable fields.
        // No arbitrary status edits; coordinate terminal states with TV5.
        throw new \LogicException('TODO: edit order');
    }
    public function assign(int $id, array $actor, ?int $staffId): void {
        // TODO: admin only; validate staff role; reject terminal orders and invalid unassign.
        // Adjust pending/assigned as agreed, append event in same transaction.
        throw new \LogicException('TODO: assign staff');
    }
    public function cancel(int $id, array $actor, string $note): void {
        // TODO: delegate to TV5 reviewed transition handler; do not implement second status writer.
        throw new \LogicException('TODO: cancel via tracking');
    }
    public function delete(int $id, array $actor): void {
        // TODO: admin only; agree cancel/delete policy with TV1; handle events/photos and stored files.
        throw new \LogicException('TODO: delete order');
    }
}
